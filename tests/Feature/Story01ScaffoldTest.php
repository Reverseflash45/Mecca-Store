<?php

use Inertia\Testing\AssertableInertia as Assert;

// Story 0.1 — Scaffold Proyek dan CI (AD-8, AD-9, AD-13, AC-S.1..AC-S.4)

it('AC-S.1 targets PHP 8.4 with MySQL and seeds cleanly after migrating', function () {
    $composer = json_decode(file_get_contents(base_path('composer.json')), true);

    expect($composer['require']['php'])->toBe('^8.4');
    expect(file_get_contents(base_path('.env.example')))->toContain('DB_CONNECTION=mysql');

    // RefreshDatabase already migrated from zero; migrate:fresh --seed on MySQL 8.4 is verified in CI.
    $this->artisan('db:seed')->assertSuccessful();
});

it('AC-S.2 creates the 14 module skeletons and the storefront, admin and types folders', function () {
    $modules = [
        'Identity', 'Customer', 'Catalog', 'Inventory', 'Pricing', 'Checkout', 'Order',
        'Payment', 'Shipping', 'Promotion', 'Return', 'Notification', 'Analytics', 'Administration',
    ];
    $parts = ['Domain', 'Actions', 'Contracts', 'Infrastructure', 'Http', 'Jobs', 'Listeners'];

    foreach ($modules as $module) {
        foreach ($parts as $part) {
            expect(is_dir(app_path("Modules/{$module}/{$part}")))->toBeTrue("missing {$module}/{$part}");
        }
    }

    expect(is_dir(resource_path('js/pages/storefront')))->toBeTrue();
    expect(is_dir(resource_path('js/pages/admin')))->toBeTrue();
    expect(is_dir(resource_path('js/types')))->toBeTrue();
});

it('AC-S.3 runs lint, types, Pest and dependency audits in CI on every push', function () {
    $ci = file_get_contents(base_path('.github/workflows/ci.yml'));

    expect($ci)->toContain('push:');
    expect($ci)->toContain('composer ci:check');
    expect($ci)->toContain('composer audit');
    expect($ci)->toContain('npm audit');
});

it('AC-S.4 ships the maroon brand token and the storefront and admin layouts', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)->toContain('--color-maroon:');
    expect($css)->toContain('--primary: var(--color-maroon)');
    expect(file_exists(resource_path('js/layouts/storefront-layout.tsx')))->toBeTrue();
    expect(file_exists(resource_path('js/layouts/admin-layout.tsx')))->toBeTrue();
});

it('renders the Inertia welcome page', function () {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('welcome'));
});

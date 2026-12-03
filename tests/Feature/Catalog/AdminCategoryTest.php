<?php

use App\Models\User;
use App\Modules\Catalog\Domain\CatalogStatus;
use App\Modules\Catalog\Domain\Category;
use Inertia\Testing\AssertableInertia as Assert;

// Story 2.1 — Admin Kelola Kategori dan Produk (AC-2.8a)

it('redirects guests from the category admin page', function () {
    $this->get(route('admin.categories.index'))->assertRedirect(route('login'));
});

it('renders the category list for an authenticated user', function () {
    $user = User::factory()->create();
    Category::factory()->count(2)->create();

    $this->actingAs($user)
        ->get(route('admin.categories.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/catalog/categories/index')
            ->has('categories', 2)
        );
});

it('creates a category with server-side defaults', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('admin.categories.store'), [
            'name' => 'Atasan Wanita',
            'status' => 'active',
            'sort_order' => 3,
        ])
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseHas('categories', [
        'name' => 'Atasan Wanita',
        'slug' => 'atasan-wanita',
        'status' => 'active',
        'sort_order' => 3,
    ]);
});

it('validates category input on the server', function () {
    $user = User::factory()->create();
    Category::factory()->create(['name' => 'Atasan Wanita']);

    $this->actingAs($user)
        ->post(route('admin.categories.store'), [
            'name' => 'Atasan Wanita',
            'status' => 'archived',
        ])
        ->assertSessionHasErrors(['name', 'status']);

    $this->assertDatabaseCount('categories', 1);
});

it('updates a category without changing its public slug', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $slug = $category->slug;

    $this->actingAs($user)
        ->put(route('admin.categories.update', $category), [
            'name' => 'Bawahan',
            'status' => 'inactive',
            'sort_order' => 5,
        ])
        ->assertRedirect(route('admin.categories.index'));

    $category->refresh();

    expect($category->name)->toBe('Bawahan')
        ->and($category->status)->toBe(CatalogStatus::Inactive)
        ->and($category->sort_order)->toBe(5)
        ->and($category->slug)->toBe($slug);
});

it('deactivates instead of deleting a category', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($user)
        ->patch(route('admin.categories.deactivate', $category))
        ->assertRedirect();

    expect($category->refresh()->status)->toBe(CatalogStatus::Inactive);
    $this->assertDatabaseHas('categories', ['id' => $category->id]);
});

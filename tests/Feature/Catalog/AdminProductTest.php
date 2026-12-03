<?php

use App\Models\User;
use App\Modules\Catalog\Domain\CatalogStatus;
use App\Modules\Catalog\Domain\Category;
use App\Modules\Catalog\Domain\Product;
use Inertia\Testing\AssertableInertia as Assert;

// Story 2.1 — Admin Kelola Kategori dan Produk (AC-2.8a)

it('renders the product list with its category', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.products.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/catalog/products/index')
            ->has('products', 1)
            ->where('products.0.category_name', $product->category->name)
        );
});

it('renders the product form with category options', function () {
    $user = User::factory()->create();
    Category::factory()->count(2)->create();

    $this->actingAs($user)
        ->get(route('admin.products.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/catalog/products/form')
            ->where('product', null)
            ->has('categories', 2)
        );
});

it('creates a product under a category', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($user)
        ->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Kemeja Linen',
            'description' => 'Kemeja bahan linen.',
            'status' => 'active',
        ])
        ->assertRedirect(route('admin.products.index'));

    $this->assertDatabaseHas('products', [
        'category_id' => $category->id,
        'name' => 'Kemeja Linen',
        'slug' => 'kemeja-linen',
        'status' => 'active',
    ]);
});

it('validates product input on the server', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('admin.products.store'), [
            'category_id' => 999,
            'name' => '',
            'status' => 'draft',
        ])
        ->assertSessionHasErrors(['category_id', 'name', 'status']);

    $this->assertDatabaseCount('products', 0);
});

it('updates a product and preserves its slug', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $slug = $product->slug;
    $category = Category::factory()->create();

    $this->actingAs($user)
        ->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'name' => 'Kemeja Linen Panjang',
            'description' => null,
            'status' => 'inactive',
        ])
        ->assertRedirect(route('admin.products.index'));

    $product->refresh();

    expect($product->name)->toBe('Kemeja Linen Panjang')
        ->and($product->category_id)->toBe($category->id)
        ->and($product->status)->toBe(CatalogStatus::Inactive)
        ->and($product->slug)->toBe($slug);
});

it('deactivates instead of deleting a product', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user)
        ->patch(route('admin.products.deactivate', $product))
        ->assertRedirect();

    expect($product->refresh()->status)->toBe(CatalogStatus::Inactive);
    $this->assertDatabaseHas('products', ['id' => $product->id]);
});

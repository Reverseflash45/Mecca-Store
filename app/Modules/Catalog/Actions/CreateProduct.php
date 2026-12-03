<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\CatalogStatus;
use App\Modules\Catalog\Domain\Concerns\GeneratesUniqueSlug;
use App\Modules\Catalog\Domain\Product;
use Illuminate\Support\Facades\DB;

final class CreateProduct
{
    use GeneratesUniqueSlug;

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data): Product
    {
        return DB::transaction(fn (): Product => Product::query()->create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $this->uniqueSlug('products', (string) $data['name']),
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? CatalogStatus::Active,
        ]));
    }
}

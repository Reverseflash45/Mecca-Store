<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\Product;
use Illuminate\Support\Facades\DB;

final class UpdateProduct
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data): Product {
            $product->fill([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'],
            ])->save();

            return $product->refresh();
        });
    }
}

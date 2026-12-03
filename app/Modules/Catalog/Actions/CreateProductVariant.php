<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\CatalogStatus;
use App\Modules\Catalog\Domain\ProductVariant;
use Illuminate\Support\Facades\DB;

final class CreateProductVariant
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(int $productId, array $data): ProductVariant
    {
        return DB::transaction(fn (): ProductVariant => ProductVariant::query()->create([
            'product_id' => $productId,
            'sku' => $data['sku'],
            'size' => $data['size'] ?? null,
            'color' => $data['color'] ?? null,
            'weight_gram' => $data['weight_gram'],
            'price_retail' => $data['price_retail'],
            'status' => $data['status'] ?? CatalogStatus::Active,
        ]));
    }
}

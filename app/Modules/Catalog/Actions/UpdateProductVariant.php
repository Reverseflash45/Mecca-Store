<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\ProductVariant;
use Illuminate\Support\Facades\DB;

final class UpdateProductVariant
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(ProductVariant $variant, array $data): ProductVariant
    {
        return DB::transaction(function () use ($variant, $data): ProductVariant {
            $variant->fill([
                'sku' => $data['sku'],
                'size' => $data['size'] ?? null,
                'color' => $data['color'] ?? null,
                'weight_gram' => $data['weight_gram'],
                'price_retail' => $data['price_retail'],
                'status' => $data['status'],
            ])->save();

            return $variant->refresh();
        });
    }
}

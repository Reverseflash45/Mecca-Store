<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\CatalogStatus;
use App\Modules\Catalog\Domain\Product;
use Illuminate\Support\Facades\DB;

final class DeactivateProduct
{
    public function handle(Product $product): Product
    {
        return DB::transaction(function () use ($product): Product {
            $product->forceFill(['status' => CatalogStatus::Inactive])->save();

            return $product->refresh();
        });
    }
}

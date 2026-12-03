<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\CatalogStatus;
use App\Modules\Catalog\Domain\ProductVariant;
use Illuminate\Support\Facades\DB;

final class DeactivateProductVariant
{
    public function handle(ProductVariant $variant): ProductVariant
    {
        return DB::transaction(function () use ($variant): ProductVariant {
            $variant->forceFill(['status' => CatalogStatus::Inactive])->save();

            return $variant->refresh();
        });
    }
}

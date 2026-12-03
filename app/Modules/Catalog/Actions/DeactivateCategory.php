<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\CatalogStatus;
use App\Modules\Catalog\Domain\Category;
use Illuminate\Support\Facades\DB;

final class DeactivateCategory
{
    public function handle(Category $category): Category
    {
        return DB::transaction(function () use ($category): Category {
            $category->forceFill(['status' => CatalogStatus::Inactive])->save();

            return $category->refresh();
        });
    }
}

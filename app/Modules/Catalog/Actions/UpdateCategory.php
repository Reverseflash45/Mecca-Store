<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\Category;
use Illuminate\Support\Facades\DB;

final class UpdateCategory
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data): Category {
            $category->fill([
                'name' => $data['name'],
                'status' => $data['status'],
                'sort_order' => $data['sort_order'] ?? $category->sort_order,
            ])->save();

            return $category->refresh();
        });
    }
}

<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\CatalogStatus;
use App\Modules\Catalog\Domain\Category;
use App\Modules\Catalog\Domain\Concerns\GeneratesUniqueSlug;
use Illuminate\Support\Facades\DB;

final class CreateCategory
{
    use GeneratesUniqueSlug;

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data): Category
    {
        return DB::transaction(fn (): Category => Category::query()->create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug('categories', (string) $data['name']),
            'status' => $data['status'] ?? CatalogStatus::Active,
            'sort_order' => $data['sort_order'] ?? 0,
        ]));
    }
}

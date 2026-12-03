<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\Product;
use App\Modules\Catalog\Domain\ProductMedia;
use App\Modules\Catalog\Infrastructure\ProductImageStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

final class StoreProductMedia
{
    public function __construct(private readonly ProductImageStore $images) {}

    public function handle(Product $product, UploadedFile $file, ?string $altText): ProductMedia
    {
        $path = $this->images->store($product->id, $file);

        try {
            return DB::transaction(function () use ($product, $path, $altText): ProductMedia {
                $nextOrder = (int) $product->media()->max('sort_order') + 1;

                return ProductMedia::query()->create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt_text' => $altText,
                    'sort_order' => $nextOrder,
                ]);
            });
        } catch (Throwable $exception) {
            $this->images->delete($path);

            throw $exception;
        }
    }
}

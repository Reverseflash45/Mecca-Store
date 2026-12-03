<?php

namespace App\Modules\Catalog\Actions;

use App\Modules\Catalog\Domain\ProductMedia;
use App\Modules\Catalog\Infrastructure\ProductImageStore;

final class DeleteProductMedia
{
    public function __construct(private readonly ProductImageStore $images) {}

    public function handle(ProductMedia $media): void
    {
        $media->delete();
        $this->images->delete($media->path);
    }
}

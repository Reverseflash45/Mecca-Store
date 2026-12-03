<?php

namespace App\Modules\Pricing\Contracts;

use App\Models\User;

/**
 * Harga agen per SKU untuk penampil tertentu (FR-029, FR-033, BRULE-11).
 *
 * Hanya mengembalikan harga bila penampil adalah agen active dengan aturan yang
 * sudah efektif; selain itu null, sehingga pengunjung, pelanggan biasa, dan agen
 * pending/suspended/rejected tidak pernah menerima harga agen (FSD 2.4).
 */
interface AgentPriceQuote
{
    /**
     * @param  array<int, int>  $retailPrices  sku_id => harga retail rupiah dari Catalog
     * @return array<int, int|null> sku_id => harga agen rupiah atau null
     */
    public function forViewer(array $retailPrices, ?User $viewer): array;
}

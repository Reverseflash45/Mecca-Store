<?php

namespace App\Modules\Pricing\Infrastructure;

use App\Models\User;
use App\Modules\Customer\Contracts\AgentDirectory;
use App\Modules\Pricing\Contracts\AgentPriceQuote;

/**
 * Default price list agen per level dari fixture PRD §12A: retail dikurangi diskon
 * level (bps), dibulatkan half-up sekali (AD-10). Override per SKU dan floor margin
 * agen menyusul di price list Story 10.3.
 */
final class LevelAgentPriceQuote implements AgentPriceQuote
{
    public function __construct(private readonly AgentDirectory $agents) {}

    public function forViewer(array $retailPrices, ?User $viewer): array
    {
        $agent = $this->agents->activeAgent($viewer?->id);

        return array_map(
            fn (int $retail): ?int => $agent === null
                ? null
                : $retail - intdiv($retail * $agent->discountBps + 5_000, 10_000),
            $retailPrices,
        );
    }
}

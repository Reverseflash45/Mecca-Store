<?php

namespace App\Modules\Customer\Domain;

use App\Modules\Administration\Contracts\Settings;

/**
 * Level agen dari setting `agent.levels` (fixture PRD §12A: Silver, Gold).
 */
final class AgentLevels
{
    public function __construct(private readonly Settings $settings) {}

    /**
     * @return list<array{code: string, label: string, discount_bps: int, min_order_qty: int, stock_visibility: string}>
     */
    public function all(): array
    {
        /** @var list<array{code: string, label: string, discount_bps: int, min_order_qty: int, stock_visibility: string}> $levels */
        $levels = $this->settings->get('agent.levels', []);

        return $levels;
    }

    /**
     * @return array{code: string, label: string, discount_bps: int, min_order_qty: int, stock_visibility: string}|null
     */
    public function find(string $code): ?array
    {
        foreach ($this->all() as $level) {
            if ($level['code'] === $code) {
                return $level;
            }
        }

        return null;
    }
}

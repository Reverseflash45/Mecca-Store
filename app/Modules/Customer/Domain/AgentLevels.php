<?php

namespace App\Modules\Customer\Domain;

use App\Modules\Administration\Contracts\Settings;

/**
 * Level agen yang dikelola owner (tabel agent_levels). Bila tabel belum diisi,
 * memakai fixture `agent.levels` dari Settings (PRD §12A).
 */
final class AgentLevels
{
    public function __construct(private readonly Settings $settings) {}

    /**
     * @return list<array{code: string, label: string, discount_bps: int, min_order_qty: int, stock_visibility: string}>
     */
    public function all(): array
    {
        $rows = AgentLevel::query()->orderBy('discount_bps')->get();

        if ($rows->isNotEmpty()) {
            $levels = [];

            foreach ($rows as $level) {
                $levels[] = $level->toRule();
            }

            return $levels;
        }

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

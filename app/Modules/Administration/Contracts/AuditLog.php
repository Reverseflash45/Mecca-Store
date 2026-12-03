<?php

namespace App\Modules\Administration\Contracts;

/**
 * Catatan aksi kritis append-only (AD-5, BRULE-26).
 *
 * Implementasi default AD-14: tulis persisten ke activity_logs tanpa layar viewer.
 * Viewer, filter, dan ekspor menyusul di Story 15.3.
 */
interface AuditLog
{
    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    public function record(
        string $actorType,
        ?int $actorId,
        string $action,
        string $objectType,
        string $objectId,
        ?array $before = null,
        ?array $after = null,
        ?string $reason = null,
    ): void;
}

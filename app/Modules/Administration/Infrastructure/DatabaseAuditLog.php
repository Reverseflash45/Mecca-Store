<?php

namespace App\Modules\Administration\Infrastructure;

use App\Modules\Administration\Contracts\AuditLog;
use App\Modules\Administration\Domain\ActivityLog;

final class DatabaseAuditLog implements AuditLog
{
    public function record(
        string $actorType,
        ?int $actorId,
        string $action,
        string $objectType,
        string $objectId,
        ?array $before = null,
        ?array $after = null,
        ?string $reason = null,
    ): void {
        ActivityLog::query()->create([
            'actor_type' => $actorType,
            'actor_id' => $actorId,
            'action' => $action,
            'object_type' => $objectType,
            'object_id' => $objectId,
            'before' => $before,
            'after' => $after,
            'reason' => $reason,
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
            'created_at' => now(),
        ]);
    }
}

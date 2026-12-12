<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Throwable;

class AuditService
{
    public static function record(string $action, ?string $subjectType = null, ?int $subjectId = null, array $metadata = []): void
    {
        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'ip_address' => request()?->ip(),
                'metadata' => $metadata ?: null,
            ]);
        } catch (Throwable) {
            // Never interrupt user request on audit failure
        }
    }
}

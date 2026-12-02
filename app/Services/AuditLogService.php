<?php

namespace App\Services;

use App\Models\Audit_log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditLogService
{
    /**
     * Record an action performed in the application.
     */
    public function logAction(
        ?string $userId,
        string $action,
        string $description,
        ?string $entityType = null,
        ?string $entityId = null
    ): ?Audit_log {

        try {
            return Audit_log::create([
                'user_id' => $userId,
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'description' => $description,
            ]);

        } catch (\Throwable $e) {

            Log::error('Audit log creation failed', [
                'user_id' => $userId,
                'action' => $action,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Record an action using the currently authenticated user.
     */
    public function log(
        string $action,
        string $description,
        ?string $entityType = null,
        ?string $entityId = null
    ): ?Audit_log {

        return $this->logAction(
            Auth::id(),
            $action,
            $description,
            $entityType,
            $entityId
        );
    }
}

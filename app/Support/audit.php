<?php

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

if (! function_exists('audit')) {
    /**
     * Record an audit log entry for sensitive or destructive actions.
     *
     * @param  array<string, mixed>  $meta
     */
    function audit(string $action, ?Model $subject = null, array $meta = [], ?int $userId = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'meta' => $meta !== [] ? $meta : null,
            'created_at' => now(),
        ]);
    }
}

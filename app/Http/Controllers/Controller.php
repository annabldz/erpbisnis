<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected function logAction(string $action, ?string $entityType = null, ?int $entityId = null, array $meta = []): void
    {
        AuditLog::record(Auth::id(), $action, $entityType, $entityId, $meta);
    }
}

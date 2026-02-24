<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(): View
    {
        Gate::authorize('import-export');

        $logs = AuditLog::with('user')->latest()->paginate(20);

        return view('admin.audit-logs', compact('logs'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index()
    {
        $logs = AuditLog::with('user')
            ->latest()
            ->get();

        $totalLogs = $logs->count();

        $createLogs = $logs->filter(function ($log) {
            return str_contains(strtolower($log->action), 'cré')
                || str_contains(strtolower($log->action), 'create');
        })->count();

        $updateLogs = $logs->filter(function ($log) {
            return str_contains(strtolower($log->action), 'modifi')
                || str_contains(strtolower($log->action), 'update');
        })->count();

        $deleteLogs = $logs->filter(function ($log) {
            return str_contains(strtolower($log->action), 'suppri')
                || str_contains(strtolower($log->action), 'delete');
        })->count();

        return view('admin.audit-logs.index', compact(
            'logs',
            'totalLogs',
            'createLogs',
            'updateLogs',
            'deleteLogs'
        ));
    }
}
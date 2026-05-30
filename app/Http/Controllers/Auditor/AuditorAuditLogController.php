<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;

class AuditorAuditLogController extends Controller
{
    public function index()
    {
        $logs = AuditLog::with('user')
            ->latest()
            ->get();

        $totalLogs = $logs->count();

        $createLogs = $logs->filter(function ($log) {
            $action = strtolower($log->action ?? '');
            return str_contains($action, 'cré')
                || str_contains($action, 'create')
                || str_contains($action, 'ajout');
        })->count();

        $updateLogs = $logs->filter(function ($log) {
            $action = strtolower($log->action ?? '');
            return str_contains($action, 'modifi')
                || str_contains($action, 'update')
                || str_contains($action, 'mis à jour');
        })->count();

        $deleteLogs = $logs->filter(function ($log) {
            $action = strtolower($log->action ?? '');
            return str_contains($action, 'suppri')
                || str_contains($action, 'delete');
        })->count();

        return view('auditor.audit-logs.index', compact(
            'logs',
            'totalLogs',
            'createLogs',
            'updateLogs',
            'deleteLogs'
        ));
    }
}
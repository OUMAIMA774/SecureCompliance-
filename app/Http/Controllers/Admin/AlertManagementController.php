<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;

class AlertManagementController extends Controller
{
    public function index()
    {
        $alerts = Alert::with('result.analysis.user')
            ->latest()
            ->get();

        $totalAlerts = $alerts->count();
        $criticalAlerts = $alerts->where('level', 'critique')->count();
        $pendingAlerts = $alerts->where('is_resolved', false)->count();
        $resolvedAlerts = $alerts->where('is_resolved', true)->count();

        return view('admin.alerts.index', compact(
            'alerts',
            'totalAlerts',
            'criticalAlerts',
            'pendingAlerts',
            'resolvedAlerts'
        ));
    }
}
<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Alert;

class AuditorAlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::with(['result.analysis.user'])
            ->latest()
            ->get();

        $totalAlerts = $alerts->count();

        $criticalAlerts = $alerts->filter(function ($alert) {
            return in_array(strtolower($alert->level ?? ''), [
                'critique',
                'critical'
            ]);
        })->count();

        $pendingAlerts = $alerts->where('is_resolved', false)->count();

        $resolvedAlerts = $alerts->where('is_resolved', true)->count();

        return view('auditor.alerts.index', compact(
            'alerts',
            'totalAlerts',
            'criticalAlerts',
            'pendingAlerts',
            'resolvedAlerts'
        ));
    }
}
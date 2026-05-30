<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Analysis;
use App\Models\Alert;
use App\Models\AuditLog;
use App\Models\ReviewTask;
use App\Models\Result;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $analysesCount = Analysis::count();
        $alertsCount = Alert::count();
        $auditLogsCount = AuditLog::count();

        $unresolvedAlertsCount = Alert::where('is_resolved', false)->count();
        $resolvedAlertsCount = Alert::where('is_resolved', true)->count();

        $resolutionRate = $alertsCount > 0
            ? round(($resolvedAlertsCount / $alertsCount) * 100)
            : 0;

        $recentUsers = User::latest()->take(5)->get();
        $recentAlerts = Alert::with('result.analysis')->latest()->take(5)->get();
        $recentAuditLogs = AuditLog::with('user')->latest()->take(10)->get();

        $openTasksCount = ReviewTask::whereIn('status', [
            'ouverte',
            'en cours',
            'en révision'
        ])->count();

        $openReviewTasks = ReviewTask::with(['analysis', 'assignedUser'])
            ->whereIn('status', ['ouverte', 'en cours', 'en révision'])
            ->latest()
            ->take(5)
            ->get();

        $adminsCount = User::where('role', 'admin')->count();
        $analystsCount = User::where('role', 'analyste')->count();
        $auditorsCount = User::where('role', 'auditeur')->count();

        // Répartition des scores de risque
        // Répartition des scores de risque  ← CORRECTION BUG 2
$riskLowCount = Analysis::whereHas('result', function ($query) {
    $query->where('risk_score', '<', 40);
})->count();

$riskMediumCount = Analysis::whereHas('result', function ($query) {
    $query->where('risk_score', '>=', 40)
          ->where('risk_score', '<', 70);   // ← < 70 au lieu de whereBetween [40,69]
})->count();

$riskHighCount = Analysis::whereHas('result', function ($query) {
    $query->where('risk_score', '>=', 70);
})->count();
        $totalScoredAnalyses = $riskLowCount + $riskMediumCount + $riskHighCount;

        $riskLowPercent = $totalScoredAnalyses > 0
            ? round(($riskLowCount / $totalScoredAnalyses) * 100)
            : 0;

        $riskMediumPercent = $totalScoredAnalyses > 0
            ? round(($riskMediumCount / $totalScoredAnalyses) * 100)
            : 0;

        $riskHighPercent = $totalScoredAnalyses > 0
            ? round(($riskHighCount / $totalScoredAnalyses) * 100)
            : 0;

        // État des tâches de révision
        $tasksOpenCount = ReviewTask::where('status', 'ouverte')->count();

        $tasksInProgressCount = ReviewTask::where('status', 'en cours')->count();

        $tasksReviewCount = ReviewTask::where('status', 'en révision')->count();

        $tasksDoneCount = ReviewTask::whereIn('status', [
            'validée',
            'fermée'
        ])->count();

        $totalReviewTasks = $tasksOpenCount
            + $tasksInProgressCount
            + $tasksReviewCount
            + $tasksDoneCount;

        $tasksProgressPercent = $totalReviewTasks > 0
            ? round(($tasksDoneCount / $totalReviewTasks) * 100)
            : 0;
    // Graphique 1 : analyses par type
$analysisTypeStats = Analysis::select('data_type', DB::raw('COUNT(*) as total'))
    ->groupBy('data_type')
    ->pluck('total', 'data_type');

$analysisTypeLabels = ['Logs', 'Incidents', 'Textes', 'Documents'];
$analysisTypeData = [
    (int) ($analysisTypeStats['log'] ?? 0),
    (int) ($analysisTypeStats['incident'] ?? 0),
    (int) ($analysisTypeStats['texte'] ?? 0),
    (int) ($analysisTypeStats['document'] ?? 0),
];

// Graphique 2 : conformité
// Graphique 2 : conformité
$complianceStats = Result::select(
        DB::raw("LOWER(compliance_status) as compliance_status"),
        DB::raw('COUNT(*) as total')
    )
    ->groupBy(DB::raw("LOWER(compliance_status)"))
    ->pluck('total', 'compliance_status');

$complianceLabels = ['Conforme', 'Non conforme', 'À vérifier'];
$complianceData = [
    (int) ($complianceStats['conforme'] ?? 0),
    (int) ($complianceStats['non conforme'] ?? 0),
    (int) ($complianceStats['à vérifier'] ?? 0),
];

// Graphique 3 : alertes des 7 derniers jours
$alertsByDay = Alert::select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
    ->where('created_at', '>=', now()->subDays(6)->startOfDay())
    ->groupBy('day')
    ->pluck('total', 'day');

$alertsTrendLabels = [];
$alertsTrendData = [];

for ($i = 6; $i >= 0; $i--) {
    $date = now()->subDays($i);
    $key = $date->format('Y-m-d');

    $alertsTrendLabels[] = $date->format('d/m');
    $alertsTrendData[] = (int) ($alertsByDay[$key] ?? 0);
}

// Graphique 4 : score moyen par type
$averageRiskStats = Analysis::join('results', 'analyses.id', '=', 'results.analysis_id')
    ->select('analyses.data_type', DB::raw('ROUND(AVG(results.risk_score)) as average_score'))
    ->groupBy('analyses.data_type')
    ->pluck('average_score', 'analyses.data_type');

$averageRiskLabels = ['Logs', 'Incidents', 'Textes', 'Documents'];
$averageRiskData = [
    (int) ($averageRiskStats['log'] ?? 0),
    (int) ($averageRiskStats['incident'] ?? 0),
    (int) ($averageRiskStats['texte'] ?? 0),
    (int) ($averageRiskStats['document'] ?? 0),
];
        return view('admin.dashboard', compact(
            'usersCount',
            'analysesCount',
            'alertsCount',
            'auditLogsCount',
            'unresolvedAlertsCount',
            'resolvedAlertsCount',
            'resolutionRate',
            'recentUsers',
            'recentAlerts',
            'recentAuditLogs',
            'openTasksCount',
            'openReviewTasks',
            'adminsCount',
            'analystsCount',
            'auditorsCount',
            'riskLowCount',
            'riskMediumCount',
            'riskHighCount',
            'totalScoredAnalyses',
            'riskLowPercent',
            'riskMediumPercent',
            'riskHighPercent',
            'tasksOpenCount',
            'tasksInProgressCount',
            'tasksReviewCount',
            'tasksDoneCount',
            'totalReviewTasks',
            'tasksProgressPercent',
            'analysisTypeLabels',
            'analysisTypeData',
            'complianceLabels',
            'complianceData',
            'alertsTrendLabels',
            'alertsTrendData',
            'averageRiskLabels',
            'averageRiskData',
        ));
    }
}
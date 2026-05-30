<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use App\Models\Alert;
use App\Models\ReviewTask;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AnalystDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalAnalyses = Analysis::where('user_id', $userId)->count();

        $activeAlerts = Alert::whereHas('result.analysis', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('is_resolved', false)->count();

        $averageScore = Analysis::where('user_id', $userId)
            ->join('results', 'analyses.id', '=', 'results.analysis_id')
            ->avg('results.risk_score');

        $averageScore = $averageScore ? round($averageScore) : 0;

        $compliantCount = Analysis::where('user_id', $userId)
            ->join('results', 'analyses.id', '=', 'results.analysis_id')
            ->where('results.compliance_status', 'conforme')
            ->count();

        $tasksToDoCount = ReviewTask::where('assigned_to', $userId)
            ->where('status', 'ouverte')
            ->count();

        $tasksInProgressCount = ReviewTask::where('assigned_to', $userId)
            ->where('status', 'en cours')
            ->whereNull('analyst_response')
            ->count();

        $tasksInReviewCount = ReviewTask::where('assigned_to', $userId)
            ->where('status', 'en révision')
            ->count();

        $tasksClosedCount = ReviewTask::where('assigned_to', $userId)
            ->where('status', 'fermée')
            ->count();

        $assignedTasksCount = ReviewTask::where('assigned_to', $userId)
            ->whereIn('status', ['ouverte', 'en cours'])
            ->whereNull('analyst_response')
            ->count();

        $returnedTasksCount = ReviewTask::where('assigned_to', $userId)
            ->where('status', 'en cours')
            ->whereNotNull('analyst_response')
            ->count();

        $closedTasksCount = ReviewTask::where('assigned_to', $userId)
            ->where('status', 'fermée')
            ->whereNull('analyst_closed_seen_at')
            ->count();

        $priorityCountsRaw = ReviewTask::where('assigned_to', $userId)
            ->selectRaw('LOWER(priority) as priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $priorityHigh = ($priorityCountsRaw['haute'] ?? 0) + ($priorityCountsRaw['high'] ?? 0);
        $priorityMedium = ($priorityCountsRaw['moyenne'] ?? 0) + ($priorityCountsRaw['medium'] ?? 0);
        $priorityLow = ($priorityCountsRaw['basse'] ?? 0) + ($priorityCountsRaw['low'] ?? 0);

        $dateKeys = collect(range(6, 0))->map(function ($i) {
            return now()->subDays($i)->format('Y-m-d');
        });

        $dateLabels = collect(range(6, 0))->map(function ($i) {
            return now()->subDays($i)->format('d/m');
        });

        $submittedByDate = ReviewTask::where('assigned_to', $userId)
            ->whereNotNull('analyst_response')
            ->whereDate('updated_at', '>=', now()->subDays(6)->format('Y-m-d'))
            ->selectRaw('DATE(updated_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $treatedEvolutionData = $dateKeys->map(function ($date) use ($submittedByDate) {
            return (int) ($submittedByDate[$date] ?? 0);
        });

        $analysisTypeRaw = Analysis::where('user_id', $userId)
            ->selectRaw('LOWER(data_type) as type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $alertSeverityRaw = Alert::whereHas('result.analysis', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->selectRaw('LOWER(level) as level, COUNT(*) as total')
            ->groupBy('level')
            ->pluck('total', 'level');

        $recentAnalyses = Analysis::with('result')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $recentTasks = ReviewTask::with('analysis')
            ->where('assigned_to', $userId)
            ->latest()
            ->take(5)
            ->get();

        $charts = [
            'status' => [
                'labels' => ['À traiter', 'En cours', 'En révision', 'Clôturées'],
                'data' => [$tasksToDoCount, $tasksInProgressCount, $tasksInReviewCount, $tasksClosedCount],
            ],
            'priority' => [
                'labels' => ['Haute', 'Moyenne', 'Basse'],
                'data' => [$priorityHigh, $priorityMedium, $priorityLow],
            ],
            'evolution' => [
                'labels' => $dateLabels,
                'data' => $treatedEvolutionData,
            ],
            'analysisTypes' => [
                'labels' => ['Log', 'Incident', 'Document', 'Texte général'],
                'data' => [
                    (int) (($analysisTypeRaw['log'] ?? 0) + ($analysisTypeRaw['logs'] ?? 0)),
                    (int) ($analysisTypeRaw['incident'] ?? 0),
                    (int) (($analysisTypeRaw['document'] ?? 0) + ($analysisTypeRaw['document textuel'] ?? 0)),
                    (int) (($analysisTypeRaw['texte'] ?? 0) + ($analysisTypeRaw['texte général'] ?? 0) + ($analysisTypeRaw['text'] ?? 0)),
                ],
            ],
            'severity' => [
                'labels' => ['Critique', 'Élevé', 'Moyen', 'Faible'],
                'data' => [
                    (int) (($alertSeverityRaw['critique'] ?? 0) + ($alertSeverityRaw['critical'] ?? 0)),
                    (int) (($alertSeverityRaw['élevé'] ?? 0) + ($alertSeverityRaw['eleve'] ?? 0) + ($alertSeverityRaw['high'] ?? 0)),
                    (int) (($alertSeverityRaw['moyen'] ?? 0) + ($alertSeverityRaw['medium'] ?? 0)),
                    (int) (($alertSeverityRaw['faible'] ?? 0) + ($alertSeverityRaw['low'] ?? 0)),
                ],
            ],
        ];
$latestClosedTask = ReviewTask::where('assigned_to', $userId)
    ->where('status', 'fermée')
    ->whereNull('analyst_closed_seen_at')
    ->latest()
    ->first();
        return view('analyst.dashboard', compact(
            'totalAnalyses',
            'activeAlerts',
            'averageScore',
            'compliantCount',
            'assignedTasksCount',
            'returnedTasksCount',
            'closedTasksCount',
            'tasksToDoCount',
            'tasksInProgressCount',
            'tasksInReviewCount',
            'tasksClosedCount',
            'recentAnalyses',
            'recentTasks',
            'charts',
            'latestClosedTask'
        ));
    }
}
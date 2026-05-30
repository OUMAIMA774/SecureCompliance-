<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Analysis;
use App\Models\Alert;
use App\Models\AuditLog;
use App\Models\ReviewTask;
use App\Models\Result;

class AuditorDashboardController extends Controller
{
    public function index()
    {
        // --- Statistiques globales ---
        $totalAnalyses = Analysis::count();
        $analysesAvecResultat = Analysis::whereHas('result')->count();

        $conformes = Analysis::whereHas('result', function ($q) {
            $q->where('compliance_status', 'conforme');
        })->count();

        $nonConformes = Analysis::whereHas('result', function ($q) {
            $q->where('compliance_status', 'non_conforme');
        })->count();

        $aVerifier = max($analysesAvecResultat - $conformes - $nonConformes, 0);

        $tauxConformite = $analysesAvecResultat > 0
            ? round(($conformes / $analysesAvecResultat) * 100)
            : 0;

        $alertesCritiques = Alert::where('level', 'critique')
            ->where('is_resolved', false)
            ->count();

        $alertesNonResolues = Alert::where('is_resolved', false)->count();

        // --- Dernières analyses ---
        $analyses = Analysis::with(['user', 'result'])
            ->latest()
            ->take(10)
            ->get();

        // --- Alertes critiques non résolues ---
        $alertesCritiquesList = Alert::with(['result.analysis.user'])
            ->where('level', 'critique')
            ->where('is_resolved', false)
            ->latest()
            ->take(8)
            ->get();

        // --- Journal d'audit récent, gardé si vous l'utilisez ailleurs ---
        $auditLogs = AuditLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        // --- Répartition par type, gardé si vous l'utilisez ailleurs ---
        $parType = Analysis::selectRaw('data_type, count(*) as total')
            ->groupBy('data_type')
            ->get();

        // --- Score moyen de risque ---
        $scoreMoyen = Result::avg('risk_score');
        $scoreMoyen = $scoreMoyen ? round($scoreMoyen, 1) : 0;

        // --- Notification auditeur : tâches envoyées par analyste ---
        $tasksPendingValidationCount = ReviewTask::where('status', 'en révision')
            ->whereNotNull('analyst_response')
            ->count();

        $latestPendingTask = ReviewTask::with(['analysis', 'assignedUser'])
            ->where('status', 'en révision')
            ->whereNotNull('analyst_response')
            ->latest()
            ->first();

        // IMPORTANT : les statuts corrects dans votre projet sont "ouverte" et "fermée"
        $tStatOpen   = ReviewTask::where('status', 'ouverte')->count();
        $tStatInProg = ReviewTask::where('status', 'en cours')->count();
        $tStatRev    = ReviewTask::where('status', 'en révision')->count();
        $tStatClosed = ReviewTask::where('status', 'fermée')->count();

        // --- Évolution des analyses sur 30 jours ---
        $evolutionLabels = [];
        $evolutionData = [];

        for ($i = 29; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $evolutionLabels[] = $day->format('d/m');
            $evolutionData[] = Analysis::whereDate('created_at', $day)->count();
        }

        // --- Sévérité selon le score de risque ---
        $sevFaible = Result::where('risk_score', '<', 30)->count();
        $sevMoyen = Result::whereBetween('risk_score', [30, 59])->count();
        $sevEleve = Result::whereBetween('risk_score', [60, 79])->count();
        $sevCritique = Result::where('risk_score', '>=', 80)->count();

        // --- Score moyen par type d'analyse ---
        $typesWithAvg = Analysis::join('results', 'analyses.id', '=', 'results.analysis_id')
            ->selectRaw('analyses.data_type, AVG(results.risk_score) as avg_score')
            ->groupBy('analyses.data_type')
            ->get();

        $avgRiskLabels = $typesWithAvg->pluck('data_type')
            ->map(fn ($type) => ucfirst($type ?? 'Non défini'))
            ->values();

        $avgRiskData = $typesWithAvg->pluck('avg_score')
            ->map(fn ($score) => round($score, 1))
            ->values();

        // --- Alertes non résolues par niveau ---
        $alertLevels = ['critique', 'élevé', 'moyen', 'faible'];

        $alertsLevelLabels = ['Critique', 'Élevé', 'Moyen', 'Faible'];
        $alertsLevelData = collect($alertLevels)->map(function ($level) {
            return Alert::where('is_resolved', false)
                ->where('level', $level)
                ->count();
        })->values();

        return view('auditor.dashboard', compact(
            'totalAnalyses',
            'analysesAvecResultat',
            'conformes',
            'nonConformes',
            'aVerifier',
            'alertesCritiques',
            'alertesNonResolues',
            'tauxConformite',
            'analyses',
            'alertesCritiquesList',
            'auditLogs',
            'parType',
            'scoreMoyen',
            'tasksPendingValidationCount',
            'latestPendingTask',
            'tStatOpen',
            'tStatInProg',
            'tStatRev',
            'tStatClosed',
            'evolutionLabels',
            'evolutionData',
            'sevFaible',
            'sevMoyen',
            'sevEleve',
            'sevCritique',
            'avgRiskLabels',
            'avgRiskData',
            'alertsLevelLabels',
            'alertsLevelData'
        ));
    }
}

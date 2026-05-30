<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Analysis;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AnalystAlertController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $criticalAnalyses = Analysis::with(['result', 'result.alerts'])
            ->where('user_id', $userId)
            ->whereHas('result.alerts', function ($query) {
                $query->where('is_resolved', false);
            })
            ->latest()
            ->get();

        return view('analyst.alerts', compact('criticalAnalyses'));
    }

    public function resolve(Alert $alert)
    {
        // Vérifier que l'alerte appartient bien à une analyse de cet analyste
        $analysis = $alert->result->analysis;

        if ($analysis->user_id !== Auth::id()) {
            abort(403);
        }

        $alert->update(['is_resolved' => true]);

// Vérifier si toutes les alertes de ce résultat sont maintenant résolues
$result = $alert->result;
$remainingAlerts = $result->alerts()->where('is_resolved', false)->count();

if ($remainingAlerts === 0) {
    // Plus aucune alerte active → conformité devient "conforme"
    $result->update(['compliance_status' => 'conforme']);
}

// Journaliser l'action
AuditLog::create([
    'user_id'     => Auth::id(),
    'action'      => 'Résolution alerte',
    'description' => 'Alerte de l\'analyse "' . $analysis->title . '" marquée comme résolue.' .
                     ($remainingAlerts === 0 ? ' Conformité mise à jour : conforme.' : ''),
]);

        // Rediriger vers la page d'où on vient
        $from = request()->query('from');

        return redirect()
            ->back()
            ->with('success', 'Alerte marquée comme résolue.');
    }
}
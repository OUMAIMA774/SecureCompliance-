<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Analysis;

class AnalysisManagementController extends Controller
{
    public function index()
    {
        $analyses = Analysis::with(['user', 'result.alerts'])->latest()->get();

        $totalAnalyses = $analyses->count();

        $totalTraitees = $analyses->filter(function ($analysis) {
            return $analysis->result !== null;
        })->count();

        $totalAlertes = $analyses->sum(function ($analysis) {
            return $analysis->result ? $analysis->result->alerts->count() : 0;
        });

        $scoreMoyen = $analyses
            ->filter(function ($analysis) {
                return $analysis->result && $analysis->result->risk_score !== null;
            })
            ->avg(function ($analysis) {
                return $analysis->result->risk_score;
            });

        return view('admin.analyses.index', compact(
            'analyses',
            'totalAnalyses',
            'totalTraitees',
            'totalAlertes',
            'scoreMoyen'
        ));
    }

    public function show($id)
    {
        $analysis = Analysis::with(['user', 'result.alerts'])->findOrFail($id);

        return view('admin.analyses.show', compact('analysis'));
    }
    public function tasks()
{
    $tasks = \App\Models\ReviewTask::with(['analysis', 'creator', 'assignedUser'])
        ->latest()
        ->get();

    return view('admin.tasks.index', compact('tasks'));
}
}
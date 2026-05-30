<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Analysis;
use Illuminate\Http\Request;

class AuditorAnalysisController extends Controller
{
    public function index(Request $request)
    {
        $query = Analysis::with(['user', 'result.alerts'])
            ->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('data_type', $request->type);
        }

        $analyses = $query->paginate(10)->withQueryString();

        return view('auditor.analyses.index', compact('analyses'));
    }

    public function show(Analysis $analysis)
    {
        $analysis->load(['user', 'result.alerts']);

        return view('auditor.analyses.show', compact('analysis'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Alert;
use App\Models\AuditLog;
use App\Models\Analysis;
use App\Services\AnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\AIAnalysisService;
use Illuminate\Support\Facades\DB;

class AnalysisController extends Controller
{
    public function index()
    {
        $analyses = Analysis::with(['result', 'result.alerts'])
    ->where('user_id', Auth::id())
    ->latest()
    ->get();

        return view('analyses.index', compact('analyses'));
    }

    public function create()
    {
        return view('analyses.create');
    }

   public function store(Request $request, AnalysisService $analysisService, AIAnalysisService $aiAnalysisService)
{
    $request->validate([
        'title'     => 'required|string|max:255',
        'data_type' => 'required|string|in:texte,log,incident,document',
        'content'   => 'required_if:data_type,texte,log,incident|nullable|string|min:10',
        'document'  => 'required_if:data_type,document|nullable|file|mimes:pdf,txt,docx|max:5120',
    ]);

    if ($request->data_type === 'document' && $request->hasFile('document')) {
        $file = $request->file('document');
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'txt') {
            $content = file_get_contents($file->getRealPath());
        } elseif ($extension === 'pdf') {
            try {
                $parser  = new \Smalot\PdfParser\Parser();
                $pdf     = $parser->parseFile($file->getRealPath());
                $content = $pdf->getText();
            } catch (\Exception $e) {
                return back()->withErrors(['document' => 'Impossible d’extraire le contenu du PDF.'])->withInput();
            }
        } elseif ($extension === 'docx') {
            try {
                $phpWord = \PhpOffice\PhpWord\IOFactory::load($file->getRealPath());
                $content = '';

                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        if (method_exists($element, 'getText')) {
                            $content .= $element->getText() . "\n";
                        }
                    }
                }
            } catch (\Exception $e) {
                return back()->withErrors(['document' => 'Impossible d’extraire le contenu du DOCX.'])->withInput();
            }
        } else {
            return back()->withErrors(['document' => 'Format non supporté.'])->withInput();
        }

        $filePath = $file->store('documents', 'public');
    } else {
        $content  = $request->content;
        $filePath = null;
    }

    if (empty(trim($content))) {
        return back()->withErrors(['document' => 'Le contenu est vide ou non extractible.'])->withInput();
    }

    try {
        $analysisResult = $aiAnalysisService->analyze($content, $request->data_type);
    } catch (\Exception $e) {
        $analysisResult = $analysisService->analyze($content, $request->data_type);
        $analysisResult['alerts'] = [];
        $analysisResult['source'] = 'locale';
    }

    DB::transaction(function () use ($request, $content, $filePath, $analysisResult, &$analysis) {
        $analysis = Analysis::create([
            'user_id'   => Auth::id(),
            'title'     => $request->title,
            'content'   => $content,
            'data_type' => $request->data_type,
            'status'    => 'terminée',
            'file_path' => $filePath,
        ]);
        
        $result = Result::create([
            'analysis_id'       => $analysis->id,
            'incident_type'     => $analysisResult['incident_type'],
            'risk_score'        => $analysisResult['risk_score'],
            'severity'          => strtolower($analysisResult['severity']),
            'compliance_status' => strtolower(str_replace('-', ' ', $analysisResult['compliance_status'])),
            'recommendation'    => $analysisResult['recommendation'],
            'source' => $analysisResult['source'] ?? 'locale',
        ]);

        if (!empty($analysisResult['alerts'])) {
            foreach ($analysisResult['alerts'] as $alertMessage) {
                Alert::create([
                    'result_id'   => $result->id,
                    'message'     => $alertMessage,
                    'level'       => strtolower($analysisResult['severity']),
                    'is_resolved' => false,
                ]);
            }
        } elseif ($analysisResult['risk_score'] >= 70) {
            Alert::create([
                'result_id'   => $result->id,
                'message'     => 'Alerte : niveau de risque élevé détecté.',
                'level'       => strtolower($analysisResult['severity']),
                'is_resolved' => false,
            ]);
        }

        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'Création analyse',
            'description' => 'Analyse "' . $analysis->title . '" créée avec un score de risque de ' . $analysisResult['risk_score'] . '.',
        ]);
    });

    return redirect()
        ->route('analyses.show', $analysis)
        ->with('success', 'Analyse ajoutée et traitée avec succès.');
}
    public function show(Analysis $analysis)
    {
        if ($analysis->user_id !== Auth::id()
            && Auth::user()->role !== 'admin'
            && Auth::user()->role !== 'auditeur') {
            abort(403);
        }

        $analysis->load('result.alerts');

        return view('analyses.show', compact('analysis'));
    }

    public function edit(Analysis $analysis)
    {
        //
    }

    public function update(Request $request, Analysis $analysis)
    {
        //
    }

    public function destroy(Analysis $analysis)
    {
        // Seul le propriétaire ou un admin peut supprimer
        if ($analysis->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $title = $analysis->title;

        // La suppression cascade : result → alerts (via onDelete('cascade') en migration)
        // Si pas de cascade en base, on supprime manuellement
        if ($analysis->result) {
            $analysis->result->alerts()->delete();
            $analysis->result->delete();
        }

        $analysis->delete();

        // Journaliser la suppression
        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'Suppression analyse',
            'description' => 'Analyse "' . $title . '" supprimée par l\'utilisateur.',
        ]);

        return redirect()
            ->route('analyses.index')
            ->with('success', 'Analyse "' . $title . '" supprimée avec succès.');
    }
}
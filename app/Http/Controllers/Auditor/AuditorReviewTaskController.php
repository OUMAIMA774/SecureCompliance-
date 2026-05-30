<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Analysis;
use App\Models\ReviewTask;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use App\Models\ReviewTaskComment;

class AuditorReviewTaskController extends Controller
{
    public function index()
    {
        $tasks = ReviewTask::with(['analysis', 'creator', 'assignedUser'])
    ->orderByRaw("CASE WHEN status = 'en révision' THEN 0 ELSE 1 END")
    ->latest('updated_at')
    ->get();

        return view('auditor.tasks.index', compact('tasks'));
    }

    public function create(Analysis $analysis)
    {
        $analysis->load('user', 'result.alerts');

        return view('auditor.tasks.create', compact('analysis'));
    }

    public function store(Request $request, Analysis $analysis)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'issue_type' => 'required|string|max:255',
            'priority' => 'required|in:faible,moyenne,haute,critique',
            'description' => 'required|string|min:10',
        ]);

        ReviewTask::create([
            'analysis_id' => $analysis->id,
            'created_by' => auth()->id(),
            'assigned_to' => $analysis->user_id,
            'title' => $request->title,
            'issue_type' => $request->issue_type,
            'priority' => $request->priority,
            'status' => 'ouverte',
            'description' => $request->description,
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Tâche créée par l’auditeur',
            'description' => 'L’auditeur a créé une tâche de révision pour l’analyse : ' . $analysis->title,
        ]);

        return redirect()
            ->route('auditor.analyses.show', $analysis)
            ->with('success', 'La tâche a été envoyée à l’analyste.');
    }

    public function show(ReviewTask $task)
{
    $task->load(['analysis.result.alerts', 'assignedUser', 'creator']);

    $returnCount = ReviewTaskComment::where('review_task_id', $task->id)
        ->where('role', 'auditeur')
        ->count();

    return view('auditor.tasks.show', compact('task', 'returnCount'));
}

    public function closeTask(ReviewTask $task)
    {
        $task->update([
            'status' => 'fermée',
        ]);

        return redirect()
            ->route('auditor.tasks.index')
            ->with('success', 'La tâche a été validée et fermée.');
    }

    public function returnToAnalyst(Request $request, ReviewTask $task)
    {
        $request->validate([
            'admin_feedback' => 'required|string|min:5',
        ]);

        $task->update([
            'status' => 'en cours',
            'admin_feedback' => $request->admin_feedback,
        ]);
        ReviewTaskComment::create([
    'review_task_id' => $task->id,
    'user_id' => auth()->id(),
    'role' => 'auditeur',
    'message' => $request->admin_feedback,
]);
        return redirect()
            ->route('auditor.tasks.index')
            ->with('success', 'La tâche a été renvoyée à l’analyste.');
    }
}
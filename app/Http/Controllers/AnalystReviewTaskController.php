<?php

namespace App\Http\Controllers;

use App\Models\ReviewTask;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use App\Models\ReviewTaskComment;

class AnalystReviewTaskController extends Controller
{
    public function index()
{
    $tasks = ReviewTask::with(['analysis.result.alerts', 'creator'])
        ->where('assigned_to', auth()->id())
        ->whereIn('status', ['ouverte', 'en cours', 'en révision'])
        ->latest('updated_at')
        ->get();

    $pageType = 'all';

    return view('analyst.tasks.index', compact('tasks', 'pageType'));
}

    public function returned()
    {
        $tasks = ReviewTask::with(['analysis.result.alerts', 'creator'])
            ->where('assigned_to', auth()->id())
            ->where('status', 'en cours')
->whereNotNull('analyst_response')
            ->latest('updated_at')
            ->get();

        $pageType = 'returned';

        return view('analyst.tasks.index', compact('tasks', 'pageType'));
    }

    public function show(ReviewTask $task)
    {
        abort_if($task->assigned_to !== auth()->id(), 403);

        $task->load(['analysis.result.alerts', 'creator']);

        return view('analyst.tasks.show', compact('task'));
    }

    public function start(ReviewTask $task)
    {
        abort_if($task->assigned_to !== auth()->id(), 403);

        if ($task->status === 'ouverte') {
            $task->update([
                'status' => 'en cours',
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'Tâche de révision commencée',
                'description' => 'L’analyste a commencé le traitement de la tâche : ' . $task->title,
            ]);
        }

        return redirect()
            ->route('analyst.tasks.show', $task)
            ->with('success', 'La tâche est maintenant en cours de traitement.');
    }

    public function submit(Request $request, ReviewTask $task)
    {
        abort_if($task->assigned_to !== auth()->id(), 403);

        $request->validate([
            'analyst_response' => 'required|string|min:10',
        ]);

        $task->update([
            'status' => 'en révision',
            'analyst_response' => $request->analyst_response,
        ]);
        ReviewTaskComment::create([
    'review_task_id' => $task->id,
    'user_id' => auth()->id(),
    'role' => 'analyste',
    'message' => $request->analyst_response,
]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'Tâche envoyée en révision',
            'description' => 'L’analyste a envoyé la tâche en révision : ' . $task->title,
        ]);

        return redirect()
            ->route('analyst.tasks.show', $task)
            ->with('success', 'Votre réponse a été envoyée en révision à l’auditeur.');
    }

    public function acknowledgeClosed(ReviewTask $task)
    {
        abort_if($task->assigned_to !== auth()->id(), 403);

        if ($task->status === 'fermée') {
            $task->update([
                'analyst_closed_seen_at' => now(),
            ]);
        }

        return back()->with('success', 'Notification masquée.');
    }
}
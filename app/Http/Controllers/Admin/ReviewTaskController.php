<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReviewTask;

class ReviewTaskController extends Controller
{
    public function index()
    {
        $tasks = ReviewTask::with(['analysis', 'creator', 'assignedUser'])
            ->latest()
            ->get();

        return view('admin.tasks.index', compact('tasks'));
    }

    public function show(ReviewTask $task)
{
    $task->load([
        'analysis.result.alerts',
        'assignedUser',
        'creator',
        'comments.user',
    ]);

    return view('admin.tasks.show', compact('task'));
}
}
<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Task::class);

        return Task::visibleTo($request->user())->get();
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        return $task;
    }
}
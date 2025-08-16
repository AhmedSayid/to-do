<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Project $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'stage' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
        ]);

        $max = (int) $project->tasks()->where('stage', $data['stage'])->max('position');

        Task::create([
            'project_id' => $project->id,
            'title'      => $data['title'],
            'stage'      => $data['stage'],
            'position'   => $max + 1,
        ]);

        return back();
    }

    public function reorder(Request $request, Project $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);

        $payload = $request->validate([
            'stage' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
            'task_ids' => ['required', 'array'],
            'task_ids.*' => [
                'integer',
                Rule::exists('tasks', 'id')->where(fn($q) => $q->where('project_id', $project->id)),
            ],
        ]);

        DB::transaction(function () use ($payload, $project) {
            foreach ($payload['task_ids'] as $i => $taskId) {
                Task::where('id', $taskId)->where('project_id', $project->id)
                    ->update([
                        'stage'    => $payload['stage'],
                        'position' => $i + 1,
                    ]);
            }
        });

        return response()->json(['ok' => true]);
    }

    public function destroy(Project $project, Task $task)
    {
        abort_unless($project->user_id === Auth::id(), 403);
        abort_unless($task->project_id === $project->id, 403);

        $task->delete();
        return response()->json(['ok' => true]);
    }
}

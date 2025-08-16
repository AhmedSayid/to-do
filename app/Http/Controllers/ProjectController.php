<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $userId = Auth::id();
        if (!$userId) return redirect()->route('login');

        $projects = Project::where('user_id', $userId)->latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) return redirect()->route('login');

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            // HEX مثل #3b82f6
            'color'    => ['required', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ]);

        // استخدم array_merge وليس +
        $project = Project::create(array_merge($data, ['user_id' => $userId]));

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'تم إنشاء المشروع');
    }

    public function show(Project $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);

        $projects   = Project::where('user_id', Auth::id())->get();
        $todo       = $project->tasks()->where('stage', 'todo')->get();
        $inProgress = $project->tasks()->where('stage', 'in_progress')->get();
        $done       = $project->tasks()->where('stage', 'done')->get();   // ← جديد


        return view('projects.show', compact('projects', 'project', 'todo', 'inProgress', 'done'));
    }
}

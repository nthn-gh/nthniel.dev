<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Inertia\Inertia;

class ProjectController extends Controller
{
    // Show the Manage Projects page
    public function index()
    {
        $projects = Project::orderBy('id', 'desc')->get();

        return Inertia::render('projects/Index', [
            'projects' => $projects,
        ]);
    }

    // Save a new project
    public function store(ProjectRequest $request)
    {
        Project::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project added.']);

        return redirect()->route('projects.index');
    }

    // Update a project
    public function update(ProjectRequest $request, Project $project)
    {
        $project->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project updated.']);

        return redirect()->route('projects.index');
    }

    // Delete a project
    public function destroy(Project $project)
    {
        $project->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project deleted.']);

        return redirect()->route('projects.index');
    }
}

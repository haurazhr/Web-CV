<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image',
        ]);

        $imagePath = $request->file('image')->store('projects', 'public');

        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'tech' => $request->tech ? explode(',', $request->tech) : [],
            'demo' => $request->demo,
            'github' => $request->github,
        ]);

        return redirect()
    ->route('admin.projects.index')
    ->with('success', 'Project created successfully.');

    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($project->image);
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        $data['tech'] = $request->tech ? explode(',', $request->tech) : [];
        $data['demo'] = $request->demo;
        $data['github'] = $request->github;

        $project->update($data);

        return redirect()
    ->route('admin.projects.index')
    ->with('success', 'Project updated successfully.');
;
    }

    public function destroy(Project $project)
    {
        Storage::disk('public')->delete($project->image);
        $project->delete();

        return redirect()
    ->route('admin.projects.index')
    ->with('success', 'Project deleted successfully.');

    }
}

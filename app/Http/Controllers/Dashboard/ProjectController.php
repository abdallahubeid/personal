<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->paginate(config('app.page_size'));

        return view('dashboard.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $project = new Project();

        return view('dashboard.projects.create', compact('project'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $path = $request->file('image')->store('uploads/projects', 'custom');

        $project = Project::create([

            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'image' => $path,

        ]);


        flash()->success('Projects added successfully');

        return redirect()->route('dashboard.projects.index');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('dashboard.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);


        $project->update([

            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,

        ]);



        if ($request->hasFile('image')) {
            File::delete(public_path($project->image));
            $path = $request->file('image')
                ->store('uploads/projects', 'custom');
            $project->update([
                'image' => $path
            ]);
        }


        flash()->info('Projects updated successfully');

        return redirect()->route('dashboard.projects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if (File::exists(public_path($project->image))) {
            File::delete(public_path($project->image));
        }

        $project->delete();

        flash()->error('Project deleted successfully');

        return redirect()->route('dashboard.projects.index');
    }
}

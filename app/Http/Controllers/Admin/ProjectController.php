<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::withTrashed()->get();

        return view('admin.projects.index')->with(compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',            
            'start_date' => 'date',
        ]);

        Project::create($request->all());

        return back()->with('notification', 'The project has been registered successfully.');
    }    
         
    public function edit($id)
    {
        $project = Project::find($id);
        $categories = $project->categories;
        $levels = $project->levels;

        return view('admin.projects.edit')->with(compact('project', 'categories', 'levels'));
    }

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'start_date' => 'date',
        ]);

        $flight = Project::find($id)->update($request->all());        

        return back()->with('notification', 'The project has been updated successfully.');
    }

    public function delete($id)
    {
        Project::find($id)->delete();

        return back()->with('notification', 'The project has been successfully disabled.');
    }

    public function restore($id)
    {
        Project::withTrashed()->find($id)->restore();

        return back()->with('notification', 'The project has been successfully enabled.');
    }
}

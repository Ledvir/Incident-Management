<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Incident;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $project = Project::find(1);
        // $categories = $project->categories;
        $categories = Category::where('project_id', 1)->get();
        return view('incidents.create')->with(compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'severity' => [
                'required',
                Rule::in(['M', 'N', 'H']),
            ],
            'title' => 'required|min:5',
            'description' => 'required|min:15',
        ]);        

        $incident = new Incident;
 
        $incident->category_id = $request->category_id;
        $incident->description = $request->description;
        $incident->severity = $request->severity;
        $incident->title = $request->title;

        $user = auth()->user();

        $incident->client_id = $user->id;
        $incident->project_id = $user->selected_project_id;
        $incident->level_id = Project::find($user->selected_project_id)->firstLevelId;

        $incident->save();
 
        return redirect('/report');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $incident = Incident::findOrFail($id);

        return view('incidents.show')->with(compact('incident'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Incident $incident)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Incident $incident)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Incident $incident)
    {
        //
    }

    public function attend()
    {
        //
    }

    public function solve()
    {
        //
    }

    public function open()
    {
        //
    }

    public function derive()
    {
        //
    }
}

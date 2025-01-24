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
        $messages = $incident->messages;

        return view('incidents.show')->with(compact('incident', 'messages'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $incident = Incident::findOrFail($id);
        $categories = $incident->project->categories;

        return view('incidents.edit')->with(compact('incident', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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

        $incident = Incident::findOrFail($id);
 
        $incident->category_id = $request->category_id;
        $incident->description = $request->description;
        $incident->severity = $request->severity;
        $incident->title = $request->title;

        $incident->save();
 
        return redirect("/see/$id");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Incident $incident)
    {
        //
    }

    public function attend($id)
    {
        $user = auth()->user();

        if (!$user->is_support) {
            return back();
        }

        $incident = Incident::findOrFail($id);

        // Is there a relationship between the user and the project?
        $project_user = ProjectUser::where('project_id', $incident->project_id)->where('user_id', $user->id)->first();

        if (!$project_user) {
            return back();
        }
        
        // Is the level the same?
        if ($proyect_user->level_id != $incident->level_id) {
            return back();
        }

        $incident->support_id = $user->id;
        $incident->save();

        return back();
    }

    public function solve($id)
    {
        $incident = Incident::findOrFail($id);

        // Is the authenticated user the author of the incident?
        if ($incident->client_id != auth()->user()->id) {
            return back();
        }

        $incident->active = 0;
        $incident->save();

        return back();
    }

    public function open($id)
    {
        $incident = Incident::findOrFail($id);
        
        // Is the authenticated user the author of the incident?
        if ($incident->client_id != auth()->user()->id) {
            return back();
        }

        $incident->active = 1;
        $incident->save();

        return back();
    }

    public function derive($id)
    {
        $incident = Incident::findOrFail($id);
        $level_id = $incident->level_id;

        $project = $incident->project;
        $levels = $project->levels;

        $next_level_id = $this->getNextLevelId($level_id, $levels);

        if ($next_level_id) {
            $incident->level_id = $next_level_id;
            $incident->support_id = null;
            $incident->save();            
            return back();
        }

        return back()->with('notification', 'It is not possible to derive because there is no next level.');        
    }

    public function getNextLevelId($level_id, $levels)
    {
        if (sizeof($levels) <= 1) {
            return null;
        }

        $position = -1;
        
        for ($i=0; $i < sizeof($levels)-1; $i++) { 
            if ($levels[$i]->id == $level_id) {
                $position = $i;
                break;
            }
        }

        if ($position == -1) {
            return null;
        }

        return $levels[$position+1]->id;
    }
}

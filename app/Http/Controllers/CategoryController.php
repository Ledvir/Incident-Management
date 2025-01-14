<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }

    public function getReport() 
    {
        // $project = Project::find(1);
        // $categories = $project->categories;
        $categories = Category::where('project_id', 1)->get();
        return view('report')->with(compact('categories'));
    }

    public function postReport(Request $request)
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
        $incident->client_id = auth()->user()->id;
 
        $incident->save();
 
        return redirect('/report');
    }
}

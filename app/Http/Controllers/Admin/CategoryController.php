<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);

        Category::create($request->all());

        return back();
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);

        $category_id = $request->input('category_id');
        
        $category = Category::find($category_id);
        
        $category->name = $request->name;

        $category->save();

        return back();
    }

    public function delete($id)
    {
        Category::find($id)->delete();

        return back();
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

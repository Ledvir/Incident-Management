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
}

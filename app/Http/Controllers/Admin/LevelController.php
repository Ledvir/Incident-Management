<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);

        Level::create($request->all());

        return back();
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);

        $level_id = $request->input('level_id');
        
        $level = Level::find($level_id);
        
        $level->name = $request->name;

        $level->save();

        return back();
    }

    public function delete($id)
    {
        Level::find($id)->delete();

        return back();
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectUser;
use Illuminate\Http\Request;

class ProjectUserController extends Controller
{
    public function store(Request $request)
    {
        // The level belongs to the project.
        // Ensure that the project exists.
        // Ensure that the level exists.
        // Ensure the user exists.
        
        $project_id = $request->project_id;
        $user_id = $request->user_id;
                
        $project_user = ProjectUser::where('project_id', $project_id)
                                    ->where('user_id', $user_id)->first();

        if ($project_user) {
            return back()->with('notification', 'The user already belongs to this project.');
        }

        $project_user = new ProjectUser;
 
        $project_user->project_id = $request->project_id;
        $project_user->user_id = $request->user_id;
        $project_user->level_id = $request->level_id;
 
        $project_user->save();
 
        return back();
    }

    public function delete($id)
    {
        ProjectUser::find($id)->delete();
        
        return back();
    }
}

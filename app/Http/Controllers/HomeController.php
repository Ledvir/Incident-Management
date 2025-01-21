<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function selectProject($id) {
        // Validate that the user is associated with the project
        $user = auth()->user();
        $user->selected_project_id = $id;
        $user->save();

        return back();
    }
}

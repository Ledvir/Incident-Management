<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{    
    public function index()
    {
        $users = User::where('role', 1)->get();

        return view('admin.users.index')->with(compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required'],
        ]);

        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 1;
        
        $user->save();

        return back()->with('notification', 'User registered successfully.');
    }

    public function edit($id)
    {
        $user = User::find($id);
        $projects = Project::all();
        $projects_user = ProjectUser::where('user_id', $user->id)->get();

        return view('admin.users.edit')->with(compact('user', 'projects', 'projects_user'));
    }

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'max:255'],            
            'password' => ['nullable', 'min:8'],
        ]);

        $user = User::find($id);

        $user->name = $request->name;                
        $password = $request->password;
        
        if ($password) {
            $user->password = Hash::make($request->input('password'));
        }
        
        $user->save();
        
        return back()->with('notification', 'User updated successfully.');
    }

    public function delete($id)
    {
        $user = User::find($id);
        $user->delete();

        return back()->with('notification', 'The user has been successfully unsubscribed.');
    }
}

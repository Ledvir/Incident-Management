<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|min:5|max:255',            
        ]);
     
        $message = new Message;
 
        $message->incident_id = $request->incident_id;
        $message->message = $request->message;
        $message->user_id = auth()->user()->id;
 
        $message->save();
 
        return back()->with('notification', 'Your message has been sent successfully.');
    }
}

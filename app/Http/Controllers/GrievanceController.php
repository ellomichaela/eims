<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class GrievanceController extends Controller
{
    public function index()
    {
        return view('team_leader.feedback-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'message' => 'required',
            'status'=> 'required',
            
        ]);
        
        Feedback::create($request->all());
         
        return redirect()->back()
                        ->with('success','Feedback created successfully.');
    }
    public function showMessage(string $id)
    {
        $feedback = Feedback::find($id);
      

        return view('committee.grievance-view', compact('feedback')); 
    }
    public function update(Request $request, string $id)
    {
        $feedback = Feedback::find($id);
        $feedback->status = $request->input('status');
        $feedback->update();

        return redirect()->route('feedbacks.index')->with('success-edit','Feedback Has Been updated successfully');
    }
}

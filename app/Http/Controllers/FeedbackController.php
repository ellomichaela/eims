<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;


class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //    $feedbacks = Feedback::all();
      
    //     return view('committee.grievance', compact('feedbacks'));
    // }

    public function index(Request $request)
    {
        $query = Feedback::query();

        // Check if filtering for new feedback only
        if ($request->has('show_new') && $request->get('show_new') == '1') {
            $query->where('status', '0');
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'read') {
                $query->where('status', '1');
            } elseif ($status === 'unread') {
                $query->where('status', '0');
            }
        }

        // Order by latest first
        $query->orderBy('created_at', 'desc');

        // Paginate results
        $feedbacks = $query->paginate(15);

        // Count for statistics
        $countZeroStatus = Feedback::where('status', '0')->count();

        return view('committee.grievance', compact('feedbacks', 'countZeroStatus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('feedback-create');
    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'message' => 'required',
            
        ]);
        
        Feedback::create($request->all());
         
        return redirect()->route('feedbacks.create')
                        ->with('success','Feedback created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $feedbacks = Feedback::find($id);
      

        return view('committee.feedback-view', compact('feedbacks')); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $feedback = Feedback::find($id);
        $feedback->status = $request->input('status');
        $feedback->update();

        return redirect()->route('feedbacks.index')->with('success-edit','Feedback Has Been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feedback= Feedback::find($id);
        $feedback->delete();
        return redirect()->back();
    }
}

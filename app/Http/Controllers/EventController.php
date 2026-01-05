<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Database\QueryException;

class EventController extends Controller
{
    /** 
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();
        $categories = Category::with('events')->get();
        return view('president.event', compact('events','categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = new Event([

            'category_id' => $request->get('category_id'),
            'name' => $request->get('name'),
           
        ]);
        $data->save();

        return redirect()->back()
                        ->with('success','Event created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {   
        
        $category = Category::pluck('name', 'id');
        $event = Event::find($id);

        return view('actor-3.event-edit', compact('event','category'));
    } 

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $event = Event::find($id);
        $event->name = $request->input('name');
        $event->category_id = $request->input('category_id');
        $event->status = $request->input('status');
        $event->update();

        return redirect()->route('event.index')->with('success-edit','Event Has Been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $event= Event::findOrFail($id);
            $event->delete();
            return redirect()->back();

        } catch (QueryException $e) {
            // Check if the error code corresponds to a foreign key constraint violation
            if ($e->getCode() == '23000') {
                // Redirect back with an error message
                return redirect()->back()->with('error', 'Cannot delete this record because it is used by another record.');
            }
    
            // If it's another type of error, rethrow it
            throw $e;
        }
    }
}

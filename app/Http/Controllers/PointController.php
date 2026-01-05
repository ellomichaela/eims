<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Point;
use Carbon\Carbon;
use App\Models\AttendanceSetting;

class PointController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        $points = Point::all();
        $settings = AttendanceSetting::first() ?? new AttendanceSetting();
        if ($settings->exists) {
            // Format the times using Carbon
            $settings->formatted_morning_login_start = $settings->morning_login_start ? Carbon::parse($settings->morning_login_start)->format('H:i') : null;
            $settings->formatted_morning_login_end = $settings->morning_login_end ? Carbon::parse($settings->morning_login_end)->format('H:i') : null;
            $settings->formatted_morning_logout_start = $settings->morning_logout_start ? Carbon::parse($settings->morning_logout_start)->format('H:i') : null;
            $settings->formatted_morning_logout_end = $settings->morning_logout_end ? Carbon::parse($settings->morning_logout_end)->format('H:i') : null;

            $settings->formatted_afternoon_login_start = $settings->afternoon_login_start ? Carbon::parse($settings->afternoon_login_start)->format('H:i') : null;
            $settings->formatted_afternoon_login_end = $settings->afternoon_login_end ? Carbon::parse($settings->afternoon_login_end)->format('H:i') : null;
            $settings->formatted_afternoon_logout_start = $settings->afternoon_logout_start ? Carbon::parse($settings->afternoon_logout_start)->format('H:i') : null;
            $settings->formatted_afternoon_logout_end = $settings->afternoon_logout_end ? Carbon::parse($settings->afternoon_logout_end)->format('H:i') : null;
        } else {
            // Set default values if necessary
            $settings->formatted_morning_login_start = null;
            $settings->formatted_morning_login_end = null;
            $settings->formatted_afternoon_login_start = null;
            $settings->formatted_afternoon_login_end = null;
        }

        return view('president.point',compact('categories','points','settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'winner' => 'required',
            'loser' => 'required',
            
        ]);
        
        Category::create($request->all());
         
        return redirect()->back()
                        ->with('success','Point created successfully.');
    }

    public function points(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'points' => 'required',
            'points_name' => 'required',
            
        ]);
        
        Point::create($request->all());
         
        return redirect()->back()
                        ->with('success','Point created successfully.');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $categories = Category::find($id);
        $categories->winner = $request->input('winner');
        $categories->loser = $request->input('loser');
        $categories->update();

        return redirect()->back()->with('success-update','Points Has Been updated successfully');
    }

    public function updateManagePoint(Request $request, string $id)
    {
        $points = Point::find($id);
        $points->name = $request->input('name');
        $points->points = $request->input('points');
        $points->update();

        return redirect()->back()->with('success-update','Points Has Been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category= Category::find($id);
        $category->delete();
        return redirect()->back();
    }

    public function destroyManagePoint(string $id)
    {
        $point= Point::find($id);
        $point->delete();
        return redirect()->back();
    }
}

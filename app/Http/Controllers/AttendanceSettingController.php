<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceSettingController extends Controller
{
  
    public function update(Request $request)
    {
        // Define the validation rules
        $rules = [
            'fine_amount' => 'nullable|numeric|min:0',
            'morning_login_start' => 'nullable',
            'morning_login_end' => 'nullable',
            'morning_logout_start' => 'nullable',
            'morning_logout_end' => 'nullable',
            'afternoon_login_start' => 'nullable',
            'afternoon_login_end' => 'nullable',
            'afternoon_logout_start' => 'nullable',
            'afternoon_logout_end' => 'nullable',
        ];
    
        // Validate only the fields that are present in the request
        $validated = $request->validate($rules);
    
        // Initialize an array to hold the updates
        $updates = [];
    
        // Format the times only for the fields that are present
        foreach ($validated as $key => $value) {
            if (in_array($key, ['morning_login_start', 'morning_login_end', 'morning_logout_start', 'morning_logout_end', 'afternoon_login_start', 'afternoon_login_end', 'afternoon_logout_start', 'afternoon_logout_end'])) {
                $updates[$key] = Carbon::createFromFormat('H:i', $value)->format('H:i:s');
            } else {
                $updates[$key] = $value;
            }
        }
    
        // Update or create the attendance settings
        AttendanceSetting::updateOrCreate(
            ['id' => 1],
            $updates
        );
    
        // Redirect back with a success message
        return redirect()->back()->with('success-attendance-settings', 'Attendance settings updated successfully!');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Facilitator;
use App\Models\Createdevent;
use App\Models\Cesa;
use Illuminate\Support\Facades\Hash;

class FacilitatorAuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('auth.login-as-facilitator');
    }

    // Handle login request
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Attempt to find the facilitator by email
        $facilitator = Facilitator::where('email', $request->email)->first();

        if ($facilitator) {
            // Retrieve the related created event
            $createdEvent = CreatedEvent::find($facilitator->created_event_id);

            if ($createdEvent) {
                // Retrieve the related cesa
                $cesa = Cesa::find($createdEvent->cesa_id);

                if ($cesa && $cesa->status == 3) {
                    // If the cesa status is 3, do not allow login
                    return back()->withErrors([
                        'email' => 'Login not allowed due to cesa status',
                    ]);
                }
            }
        }

        // Attempt to login using facilitator guard
        if (Auth::guard('facilitator')->attempt($request->only('email', 'password'))) { 
            // Redirect to facilitator dashboard on success
            return redirect()->route('my.schedules')->with('success', 'Logged in successfully');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password',
        ]);
    }


    // Handle logout
    public function logout()
    {
        Auth::guard('facilitator')->logout();
        return redirect()->route('index.dashboard')->with('success', 'Logged out successfully');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cesa;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;

class TeamLeaderAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login-as-teamLeader');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
    
        // Attempt to find the team leader by email
        $teamLeader = Team::where('email', $request->email)->first();
    
        if ($teamLeader) {
            // Retrieve the related cesa
            $cesa = Cesa::find($teamLeader->cesa_id);
    
            if ($cesa && $cesa->status == 3) {
                // If the cesa status is 3, do not allow login
                return back()->withErrors([
                    'email' => 'Login not allowed due to cesa status',
                ]);
            }
        }
    
        // Attempt to login using team guard
        if (Auth::guard('team')->attempt($request->only('email', 'password'))) {
            // Redirect to team leader dashboard on success
            return redirect()->route('teamLeader.dashboard')->with('success', 'Logged in successfully');
        }
    
        return back()->withErrors([
            'email' => 'Invalid email or password',
        ]);
    }
    

    public function logout()
    {
        Auth::guard('team')->logout();
        return redirect()->route('index.dashboard')->with('success', 'Logged out successfully');
    }
}

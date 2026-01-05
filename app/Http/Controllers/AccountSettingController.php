<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AccountSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if(Auth::user()->hasRole('Sport-Executive'))
        {
            return view('sport_executive.account-setting');
        }
        else if(Auth::user()->hasRole('Vice-President'))
        {
            return view('vice_president.account-setting');
            
        }else if(Auth::user()->hasRole('President'))
        { 

            return view('president.account-setting');
        }
        else if(Auth::user()->hasRole('Administrator'))
        { 

            return view('admin.account-setting');
        }
        else if(Auth::user()->hasRole('Grievance-Committee'))
        { 

            return view('committee.account-setting');
        }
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
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'newpassword' => 'nullable|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($id);
        $user->name = $validatedData['name'];

        if ($request->filled('newpassword')) {
            $user->password = bcrypt($request->input('newpassword'));
        }

        $user->save();

        $roleRedirects = [
            'Sport-Executive' => 'account-sport-executive.index',
            'Vice-President' => 'account-vice-president.index',
            'President' => 'account-president.index',
            'Administrator' => 'account-administrator.index',
            'Grievance-Committee' => 'account-committee.index',
        ];

        foreach ($roleRedirects as $role => $route) {
            if (Auth::user()->hasRole($role)) {
                return redirect()->route($route)->with('success-edit', 'User has been updated successfully');
            }
        }

        return redirect()->back()->with('error', 'User role not found');
    }

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

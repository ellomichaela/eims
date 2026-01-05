<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use DB;
use Hash;
use Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.user-add',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input data including image
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // Validate image
        ]);

        // Handle the image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('users', 'public');
        }

        // Insert the user and get the ID
        $id = DB::table('users')->insertGetId([
            'name' => $request->get('name'),
            'email' => $request->get('email'),
            'password' => Hash::make($request->password),
            'image' => $imagePath, // Store the image path
        ]);

        // Find the user and attach the role
        $user = User::find($id);
        $user->roles()->attach($request->role_id);
        $user->save();

        return redirect()->route('users.index')
                        ->with('success', 'User created successfully.');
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
        $user = User::find($id);
        $roles = Role::pluck('name', 'id');
        $userRoles = $user->roles->pluck('id')->toArray();

        return view('admin.user-edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);
    
        // Validate the request
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // Image validation
        ]);
    
        // Update user details
        $user->name = $request->name;
        $user->email = $request->email;
    
        // Update password only if provided
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
    
        // Handle the image upload
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }
            // Store the new image
            $user->image = $request->file('image')->store('users', 'public');
        }
    
        $user->save();
    
        // Update roles
        $user->roles()->sync($request->roles);
    
        return redirect()->route('users.index')->with('success-edit', 'User updated successfully.');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user= User::find($id);
        $user->delete();
        return redirect()->back();
    }
}

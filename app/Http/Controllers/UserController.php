<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('school.admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('school.admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|min:10|max:12',
            'role' => 'required|in:admin,principal,accountant,staff',
            'password' => 'required|string|min:8|confirmed',
            'status' => 'required|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => $request->password,
            'status' => $request->status,
        ];

        User::create($data);
        return redirect()->route('users.index')->with('success', 'User added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('school.admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
         $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|min:10|max:12',
            'role' => 'required|in:admin,principal,accountant,staff',
            // 'password' => 'nullable|string|min:8|confirmed',
            'status' => 'required|boolean',
        ]);

        if($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email, 
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => $request->password,
            'status' => $request->status,
        ];

        if(empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        return redirect()->route('users.index')->with('success', 'Record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Record deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
// use App\Models\y;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return view('school.admin.teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('school.admin.teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|string|min:10|max:12',
            'qualification' => 'required|string|max:10',
            'subject' => 'required',
            'wing' => 'required',
            'status' => 'required',
            'address' => 'required|string|min:10',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'qualification' => $request->qualification,
            'subject' => $request->subject,
            'wing' => $request->wing,
            'status' => $request->status,
            'address' => $request->address,
        ];

        Teacher::create($data);
        return redirect()->route('teachers.index')->with('success', 'Student added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('school.admin.teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|string|min:10|max:12',
            'qualification' => 'required|string|max:10',
            'subject' => 'required',
            'wing' => 'required',
            'status' => 'required',
            'address' => 'required|string|min:10',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'qualification' => $request->qualification,
            'subject' => $request->subject,
            'wing' => $request->wing,
            'status' => $request->status,
            'address' => $request->address,
        ];

        $teacher->update($data);
        return redirect()->route('teachers.index')->with('success', 'Record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        // dd($teacher);
        // echo 'dkjah';

        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Record deleted successfully.');
    }
}

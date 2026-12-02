<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        // dd($students);
        return view('school.admin.students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('school.admin.students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'parent'=>'required',
            'phone'=>'required|string|min:10|max:12',
            'class'=>'required',
            'section'=>'required',
            'address'=>'required|string|min:10',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'parent' => $request->parent,
            'phone' => $request->phone,
            'address' => $request->address,
            'class' => $request->class,
            'section' => $request->section,
            'status' => $request->status,
        ];

        Student::create($data);
        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        // $students = Student::find($student);
        // dd($student);
        return view('school.admin.students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
         $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'parent'=>'required',
            'phone'=>'required|string|min:10|max:12',
            'class'=>'required',
            'section'=>'required',
            'address'=>'required|string|min:10',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'parent' => $request->parent,
            'phone' => $request->phone,
            'address' => $request->address,
            'class' => $request->class,
            'section' => $request->section,
            'status' => $request->status,
        ];

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Record deleted successfully.');
    }
}

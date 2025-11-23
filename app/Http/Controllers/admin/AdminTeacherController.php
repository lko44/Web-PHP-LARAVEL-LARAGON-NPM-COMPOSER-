<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class AdminTeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::with('subjects')->get();
          $subjects = Subject::all();
        return view('components.admin.teacher.index', [
            'title' => 'Teacher List',
            'teachers' => $teachers,
            'subjects' => $subjects
            
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subjects = Subject::all();
        return view('components.admin.teacher.create', compact('subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Teacher::create([
            'name' => $request->name,
            'subject_id' => $request->subject_id,
            'phone' => $request->phone,
            'email' => $request->email,
            'adress' => $request->adress, // sesuai database yg typo
        ]);


        return redirect()->route('admin.teacher.index');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $teacher = Teacher::with('subjects')->findOrFail($id);

        return response()->json($teacher);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        $subjects = Subject::all();
        return view('components.admin.teacher.edit', compact('teacher', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);


        $teacher->update([
            'name' => $request->name,
            'subject_id' => $request->subject_id,
            'phone' => $request->phone,
            'email' => $request->email,
            'adress' => $request->adress,
        ]);


        return redirect()->route('admin.teacher.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Teacher::findOrFail($id)->delete();
        return redirect()->route('admin.teacher.index');
    }
}

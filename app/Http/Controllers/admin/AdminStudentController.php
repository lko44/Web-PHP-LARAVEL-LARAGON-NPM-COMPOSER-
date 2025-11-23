<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;

class AdminStudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('classroom')->get();
        $classrooms = Classroom::all();

        return view('components.admin.student.index', [
            'title' => 'Students',
            'students' => $students,
            'classrooms' => $classrooms,
        ]);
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
    public function store(Request $r)
    {
        Student::create([
            'name' => $r->name,
            'email' => $r->email,
            'classroom_id' => $r->classroom_id,
            'adress' => $r->adress,
            'Birthday' => $r->Birthday,
        ]);

        return back();
    }




    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $student = Student::with('classroom')->findOrFail($id);

        return response()->json($student);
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
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'classroom_id' => $request->classroom_id,
            'adress' => $request->address,   // FIXED
            'Birthday' => $request->Birthday,
        ]);

        return redirect()->route('students.index');
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data berhasil dihapus !');
    }
}

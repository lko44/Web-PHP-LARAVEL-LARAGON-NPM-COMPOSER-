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
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::with('classroom')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('classroom', function ($qc) use ($search) {
                            $qc->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->paginate(3)
            ->withQueryString();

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
        $validated = $r->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'classroom_id' => 'required',
            'adress' => 'required',
            'Birthday' => 'required|date',
        ]);

        Student::create($validated);

        return back()->with('success', 'Student added!');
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

        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'classroom_id' => 'required',
            'adress' => 'required',
            'Birthday' => 'required|date',
        ]);

        $student->update($validated);

        return redirect()->back()->with('success', 'Student updated successfully!');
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

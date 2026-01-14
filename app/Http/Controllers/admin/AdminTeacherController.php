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
    public function index(Request $request)
    {
        $search = $request->search;

        $teachers = Teacher::with('subjects')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('subjects', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->paginate(3)
            ->withQueryString();

        $subjects = Subject::doesntHave('teacher')->get();

        return view('components.admin.teacher.index', [
            'title' => 'Teacher List',
            'teachers' => $teachers,
            'subjects' => $subjects,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subjects = Subject::doesntHave('teacher')->get();
        return view('components.admin.teacher.create', compact('subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'subject_id' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:teachers,email',
            'adress' => 'required',
        ]);

        Teacher::create($validated);

        return back()->with('success', 'Teacher added!');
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
        $teacher = Teacher::with('subject')->findOrFail($id);

        $subjects = Subject::whereDoesntHave('teacher')
            ->orWhere('id', $teacher->subject_id)
            ->get();

        return view('components.admin.teacher.edit', compact('teacher', 'subjects'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email,' . $id,
            'phone' => 'required',
            'adress' => 'required',
            'subject_id' => 'required|unique:teachers,subject_id,' . $id,
        ]);


        $teacher->update($validated);

        return redirect()->back()->with('success', 'Teacher updated successfully!');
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

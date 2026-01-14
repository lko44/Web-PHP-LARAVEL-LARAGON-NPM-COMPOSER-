<?php

namespace App\Http\Controllers\admin;

use App\Models\Guardian;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminGuardianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $guardians = Guardian::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('Job', 'like', "%{$search}%")
                ->orWhere('Phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        })
        ->paginate(3)
        ->withQueryString();

        return view('components.admin.guardian.index', [
            'title' => 'Guardian List',
            'guardian' => $guardians,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        return view('components.admin.guardian.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'Job' => 'required',
            'Phone' => 'required',
            'email' => 'required|email|unique:guardians,email',
        ]);

        Guardian::create($validated);

        return redirect()->back()->with('success', 'Guardian added!');
    }




    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $guardian = Guardian::findOrFail($id);

        return view('components.admin.guardian.show', compact('guardian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $guardian = Guardian::findOrFail($id);

        return view('components.admin.guardian.edit', compact('guardian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $guardian = Guardian::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required',
            'Job' => 'required',
            'Phone' => 'required',
            'email' => 'required|email|unique:guardians,email,' . $id,
        ]);

        $guardian->update($validated);

        return back()->with('success', 'Guardian updated!');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Guardian::destroy($id);

        return redirect()->route('admin.guardian.index')->with('success', 'Guardian deleted');
    }
}

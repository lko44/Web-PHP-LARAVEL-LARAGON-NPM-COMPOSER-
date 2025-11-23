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
    public function index()
    {
        $guardian = Guardian::all();
        return view('components.admin.guardian.index', [
            'title' => 'Guardian',
            'guardian' => $guardian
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
        Guardian::create([
            'name' => $request->name,
            'Job' => $request->job,
            'Phone' => $request->phone,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Guardian added');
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
        $validated = $request->validate([
            'name' => 'required',
            'Job' => 'required',
            'Phone' => 'required',
            'email' => 'required|email',
        ]);

        Guardian::findOrFail($id)->update($validated);

        return redirect()->route('admin.guardian.index')->with('success', 'Guardian updated!');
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

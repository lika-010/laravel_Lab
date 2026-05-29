<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use Illuminate\Http\Request;

class GenderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $genders = Gender::latest()->get();

        return view('pages.genders.index', compact('genders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.genders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Gender::create([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('genders.index')
            ->with('success', 'Gender created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $gender = Gender::findOrFail($id);

        return view('pages.genders.show', compact('gender'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gender = Gender::findOrFail($id);

        return view('pages.genders.edit', compact('gender'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $gender = Gender::findOrFail($id);

        $gender->update([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('genders.index')
            ->with('success', 'Gender updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gender = Gender::findOrFail($id);

        $gender->delete();

        return redirect()
            ->route('genders.index')
            ->with('success', 'Gender deleted successfully.');
    }
}
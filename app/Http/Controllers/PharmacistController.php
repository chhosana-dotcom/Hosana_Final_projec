<?php

namespace App\Http\Controllers;

use App\Models\Pharmacist;
use Illuminate\Http\Request;

class PharmacistController extends Controller
{
    /**
     * Display a listing of pharmacists.
     */
    public function index()
    {
        $pharmacists = Pharmacist::paginate(15);
        return view('pharmacists.index', compact('pharmacists'));
    }

    /**
     * Show the form for creating a new pharmacist.
     */
    public function create()
    {
        return view('pharmacists.create');
    }

    /**
     * Store a newly created pharmacist in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Name' => 'required|string|max:255',
            'LicenseNumber' => 'required|string|max:255|unique:pharmacists',
            'ContactInfo' => 'required|string|max:255',
            'Status' => 'required|in:Active,Inactive',
        ]);

        Pharmacist::create($validated);

        return redirect()->route('pharmacists.index')->with('success', 'Pharmacist added successfully!');
    }

    /**
     * Display the specified pharmacist.
     */
    public function show(Pharmacist $pharmacist)
    {
        $pharmacist->load('prescriptions');
        return view('pharmacists.show', compact('pharmacist'));
    }

    /**
     * Show the form for editing the specified pharmacist.
     */
    public function edit(Pharmacist $pharmacist)
    {
        return view('pharmacists.edit', compact('pharmacist'));
    }

    /**
     * Update the specified pharmacist in storage.
     */
    public function update(Request $request, Pharmacist $pharmacist)
    {
        $validated = $request->validate([
            'Name' => 'required|string|max:255',
            'LicenseNumber' => 'required|string|max:255|unique:pharmacists,LicenseNumber,' . $pharmacist->id,
            'ContactInfo' => 'required|string|max:255',
            'Status' => 'required|in:Active,Inactive',
        ]);

        $pharmacist->update($validated);

        return redirect()->route('pharmacists.index')->with('success', 'Pharmacist updated successfully!');
    }

    /**
     * Remove the specified pharmacist from storage.
     */
    public function destroy(Pharmacist $pharmacist)
    {
        $pharmacist->delete();
        return redirect()->route('pharmacists.index')->with('success', 'Pharmacist deleted successfully!');
    }
}

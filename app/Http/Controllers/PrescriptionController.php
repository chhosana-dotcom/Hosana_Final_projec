<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Pharmacist;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of prescriptions.
     */
    public function index()
    {
        $prescriptions = Prescription::with('patient', 'pharmacist')->paginate(15);
        return view('prescriptions.index', compact('prescriptions'));
    }

    /**
     * Show the form for creating a new prescription.
     */
    public function create()
    {
        $patients = Patient::all();
        $pharmacists = Pharmacist::all();
        return view('prescriptions.create', compact('patients', 'pharmacists'));
    }

    /**
     * Store a newly created prescription in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'PatientID' => 'required|exists:patients,id',
            'PharmacistID' => 'required|exists:pharmacists,id',
            'DocterName' => 'required|string|max:255',
            'PrescriptionDate' => 'required|date',
            'Status' => 'required|in:Pending,Completed,Cancelled',
        ]);

        Prescription::create($validated);

        return redirect()->route('prescriptions.index')->with('success', 'Prescription created successfully!');
    }

    /**
     * Display the specified prescription.
     */
    public function show(Prescription $prescription)
    {
        $prescription->load('patient', 'pharmacist', 'dispenses');
        return view('prescriptions.show', compact('prescription'));
    }
    /**
     * Show the form for editing the specified prescription.
     */
    public function edit(Prescription $prescription)
    {
        $patients = Patient::all();
        $pharmacists = Pharmacist::all();
        return view('prescriptions.edit', compact('prescription', 'patients', 'pharmacists'));
    }

    /**
     * Update the specified prescription in storage.
     */
    public function update(Request $request, Prescription $prescription)
    {
        $validated = $request->validate([
            'PatientID' => 'required|exists:patients,id',
            'PharmacistID' => 'required|exists:pharmacists,id',
            'DocterName' => 'required|string|max:255',
            'PrescriptionDate' => 'required|date',
            'Status' => 'required|in:Pending,Completed,Cancelled',
        ]);

        $prescription->update($validated);

        return redirect()->route('prescriptions.index')->with('success', 'Prescription updated successfully!');
    }

    /**
     * Remove the specified prescription from storage.
     */
    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return redirect()->route('prescriptions.index')->with('success', 'Prescription deleted successfully!');
    }
}

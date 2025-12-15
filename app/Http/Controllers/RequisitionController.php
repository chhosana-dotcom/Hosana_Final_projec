<?php

namespace App\Http\Controllers;

use App\Models\Requisition;
use App\Models\Staff;
use App\Models\Item;
use Illuminate\Http\Request;

class RequisitionController extends Controller
{
    /**
     * Display a listing of requisitions.
     */
    public function index()
    {
        $requisitions = Requisition::with('staff', 'item')->paginate(15);
        return view('requisitions.index', compact('requisitions'));
    }

    /**
     * Show the form for creating a new requisition.
     */
    public function create()
    {
        $staff = Staff::all();
        $items = Item::all();
        return view('requisitions.create', compact('staff', 'items'));
    }

    /**
     * Store a newly created requisition in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'StaffID' => 'required|exists:staff,id',
            'ItemID' => 'required|exists:items,id',
            'QuantityRequested' => 'required|integer|min:1',
            'RequestedDate' => 'required|date',
        ]);

        Requisition::create($validated);

        return redirect()->route('requisitions.index')->with('success', 'Requisition created successfully!');
    }

    /**
     * Display the specified requisition.
     */
    public function show(Requisition $requisition)
    {
        $requisition->load('staff', 'item', 'acknowledgment');
        return view('requisitions.show', compact('requisition'));
    }

    /**
     * Show the form for editing the specified requisition.
     */
    public function edit(Requisition $requisition)
    {
        $staff = Staff::all();
        $items = Item::all();
        return view('requisitions.edit', compact('requisition', 'staff', 'items'));
    }

    /**
     * Update the specified requisition in storage.
     */
    public function update(Request $request, Requisition $requisition)
    {
        $validated = $request->validate([
            'StaffID' => 'required|exists:staff,id',
            'ItemID' => 'required|exists:items,id',
            'QuantityRequested' => 'required|integer|min:1',
            'RequestedDate' => 'required|date',
        ]);

        $requisition->update($validated);

        return redirect()->route('requisitions.index')->with('success', 'Requisition updated successfully!');
    }

    /**
     * Remove the specified requisition from storage.
     */
    public function destroy(Requisition $requisition)
    {
        $requisition->delete();
        return redirect()->route('requisitions.index')->with('success', 'Requisition deleted successfully!');
    }
}

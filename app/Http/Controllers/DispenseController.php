<?php

namespace App\Http\Controllers;

use App\Models\Dispense;
use Illuminate\Http\Request;

class DispenseController extends Controller
{
    /**
     * Display a listing of dispenses.
     */
    public function index()
    {
        $dispenses = Dispense::with('item', 'prescription')->paginate(15);
        return view('dispenses.index', compact('dispenses'));
    }

    /**
     * Display the specified dispense.
     */
    public function show(Dispense $dispense)
    {
        $dispense->load('item', 'prescription');
        return view('dispenses.show', compact('dispense'));
    }
}

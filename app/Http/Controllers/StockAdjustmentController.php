<?php

namespace App\Http\Controllers;

use App\Models\StockAdjustment;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    /**
     * Display a listing of stock adjustments.
     */
    public function index()
    {
        $adjustments = StockAdjustment::with('item')->paginate(15);
        return view('stock-adjustments.index', compact('adjustments'));
    }

    /**
     * Display the specified stock adjustment.
     */
    public function show(StockAdjustment $adjustment)
    {
        $adjustment->load('item');
        return view('stock-adjustments.show', compact('adjustment'));
    }
}

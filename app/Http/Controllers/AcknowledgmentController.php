<?php

namespace App\Http\Controllers;

use App\Models\Acknowledgment;
use Illuminate\Http\Request;

class AcknowledgmentController extends Controller
{
    /**
     * Display a listing of acknowledgments.
     */
    public function index()
    {
        $acknowledgments = Acknowledgment::with('requisition', 'staff')->paginate(15);
        return view('acknowledgments.index', compact('acknowledgments'));
    }

    /**
     * Display the specified acknowledgment.
     */
    public function show(Acknowledgment $acknowledgment)
    {
        $acknowledgment->load('requisition', 'staff');
        return view('acknowledgments.show', compact('acknowledgment'));
    }
}

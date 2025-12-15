<?php

namespace App\Http\Controllers;

use App\Models\Issuance;
use Illuminate\Http\Request;

class IssuanceController extends Controller
{
    /**
     * Display a listing of issuances.
     */
    public function index()
    {
        $issuances = Issuance::with('item', 'staff')->paginate(15);
        return view('issuances.index', compact('issuances'));
    }

    /**
     * Display the specified issuance.
     */
    public function show(Issuance $issuance)
    {
        $issuance->load('item', 'staff');
        return view('issuances.show', compact('issuance'));
    }
}

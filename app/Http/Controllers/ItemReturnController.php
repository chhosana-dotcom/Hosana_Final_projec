<?php

namespace App\Http\Controllers;

use App\Models\ItemReturn;
use Illuminate\Http\Request;

class ItemReturnController extends Controller
{
    /**
     * Display a listing of returns.
     */
    public function index()
    {
        $returns = ItemReturn::with('item', 'dispense')->paginate(15);
        return view('returns.index', compact('returns'));
    }

    /**
     * Display the specified return.
     */
    public function show(ItemReturn $return)
    {
        $return->load('item', 'dispense');
        return view('returns.show', compact('return'));
    }
}

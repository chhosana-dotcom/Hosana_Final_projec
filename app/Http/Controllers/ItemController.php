<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of items.
     */
    public function index()
    {
        $items = Item::paginate(15);
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new item.
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Store a newly created item in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ItemName' => 'required|max:255',
            'Category' => 'required|max:255',
            'Description' => 'nullable|string',
            'Supplier' => 'required|max:255',
            'UnitPrice' => 'required|numeric|min:0',
            'InitialQuantity' => 'required|integer|min:0',
            'ExpiryDate' => 'nullable|date',
            'CurrentStock' => 'required|integer|min:0',
            'ReorderLevel' => 'required|integer|min:0',
            'Status' => 'required|in:Active,Inactive,Discontinued',
        ]);

        Item::create($validated);

        return redirect()->route('items.index')
            ->with('success', 'Item created successfully.');
    }

    /**
     * Display the specified item.
     */
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    /**
     * Update the specified item in storage.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'ItemName' => 'required|max:255',
            'Category' => 'required|max:255',
            'Description' => 'nullable|string',
            'Supplier' => 'required|max:255',
            'UnitPrice' => 'required|numeric|min:0',
            'InitialQuantity' => 'required|integer|min:0',
            'ExpiryDate' => 'nullable|date',
            'CurrentStock' => 'required|integer|min:0',
            'ReorderLevel' => 'required|integer|min:0',
            'Status' => 'required|in:Active,Inactive,Discontinued',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')
            ->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Item deleted successfully.');
    }
}

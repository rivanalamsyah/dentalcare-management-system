<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\DentalSupply;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $items = DentalSupply::latest()->paginate(10);
        
        $totalItems = DentalSupply::count();
        $lowStock = DentalSupply::whereColumn('quantity', '<=', 'reorder_level')->count();
        $totalValue = DentalSupply::sum(\DB::raw('quantity * unit_price'));

        return view('admin.inventory.index', compact('items', 'totalItems', 'lowStock', 'totalValue'));
    }

    public function create()
    {
        return view('admin.inventory.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:dental_supplies',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string',
        ]);

        DentalSupply::create($request->all());

        return redirect()->route('admin.inventory.index')->with('success', 'Item added to inventory.');
    }

    public function edit(DentalSupply $inventory)
    {
        return view('admin.inventory.edit', ['item' => $inventory]);
    }

    public function update(Request $request, DentalSupply $inventory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
        ]);

        $inventory->update($request->all());

        return redirect()->route('admin.inventory.index')->with('success', 'Inventory updated.');
    }

    public function destroy(DentalSupply $inventory)
    {
        $inventory->delete();
        return redirect()->route('admin.inventory.index')->with('success', 'Item removed from inventory.');
    }
}

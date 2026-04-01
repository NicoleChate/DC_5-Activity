<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function index()
    {
        return Inertia::render('Inventories/Index', [
            'inventories' => Inventory::with('product')->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Inventories/Create', [
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        Inventory::create($request->all());
        return redirect()->route('inventories.index');
    }

    public function edit(Inventory $inventory)
    {
        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory,
            'products' => Product::all()
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $inventory->update($request->all());
        return redirect()->route('inventories.index');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return back();
    }
}

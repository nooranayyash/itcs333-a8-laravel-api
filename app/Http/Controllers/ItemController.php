<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // TODO: implement the five REST actions per the README contract.

   public function index()
{
    return response()->json(['data' => Item::all()], 200);
}
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0'
    ]);

    $item = Item::create($validated);

    return response()->json($item, 201);
}

    public function show(string $id)
    {
        return response()->json(['error' => 'not implemented'], 501);
    }

    public function update(Request $request, string $id)
    {
        return response()->json(['error' => 'not implemented'], 501);
    }

    public function destroy(string $id)
    {
        return response()->json(['error' => 'not implemented'], 501);
    }
}

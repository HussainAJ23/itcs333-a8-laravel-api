<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Validation rules shared by store() and update()
    private array $rules = [
        'name'  => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'nullable|integer|min:0',
    ];

    // GET /api/items
    public function index()
    {
        return response()->json(['data' => Item::all()]);
    }

    // POST /api/items  (invalid input -> 422 automatically)
    public function store(Request $request)
    {
        $data = $request->validate($this->rules);
        $item = Item::create($data);
        return response()->json($item, 201);
    }

    // GET /api/items/{item}  (missing id -> 404 automatically)
    public function show(Item $item)
    {
        return response()->json($item);
    }

    // PUT /api/items/{item}
    public function update(Request $request, Item $item)
    {
        $data = $request->validate($this->rules);
        $item->update($data);
        return response()->json($item);
    }

    // DELETE /api/items/{item}
    public function destroy(Item $item)
    {
        $item->delete();
        return response()->json(['deleted' => true]);
    }
}
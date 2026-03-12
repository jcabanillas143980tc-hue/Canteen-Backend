<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller {
    public function index(Request $request) {
        $query = MenuItem::with('category');
        if ($request->category_id)  $query->where('category_id', $request->category_id);
        if ($request->search)       $query->where('name', 'like', "%{$request->search}%");
        if ($request->available)    $query->where('is_available', true);
        return response()->json($query->orderBy('name')->paginate(20));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'category_id'         => 'required|exists:categories,id',
            'name'                => 'required|string|max:255',
            'description'         => 'nullable|string',
            'price'               => 'required|numeric|min:0',
            'stock_quantity'      => 'required|integer|min:0',
            'low_stock_threshold' => 'sometimes|integer|min:0',
            'is_available'        => 'sometimes|boolean',
            'image'               => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menu-items', 'public');
        }
        $item = MenuItem::create($data);
        return response()->json($item->load('category'), 201);
    }

    public function show(MenuItem $menuItem) {
        return response()->json($menuItem->load('category'));
    }

    public function update(Request $request, MenuItem $menuItem) {
        $data = $request->validate([
            'category_id'         => 'sometimes|exists:categories,id',
            'name'                => 'sometimes|string|max:255',
            'description'         => 'nullable|string',
            'price'               => 'sometimes|numeric|min:0',
            'stock_quantity'      => 'sometimes|integer|min:0',
            'low_stock_threshold' => 'sometimes|integer|min:0',
            'is_available'        => 'sometimes|boolean',
            'image'               => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            if ($menuItem->image) Storage::disk('public')->delete($menuItem->image);
            $data['image'] = $request->file('image')->store('menu-items', 'public');
        }
        $menuItem->update($data);
        return response()->json($menuItem->load('category'));
    }

    public function destroy(MenuItem $menuItem) {
        if ($menuItem->image) Storage::disk('public')->delete($menuItem->image);
        $menuItem->delete();
        return response()->json(['message' => 'Menu item deleted.']);
    }

    public function toggleAvailability(MenuItem $menuItem) {
        $menuItem->update(['is_available' => !$menuItem->is_available]);
        return response()->json($menuItem);
    }
}
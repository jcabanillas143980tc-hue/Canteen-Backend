<?php
namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\InventoryLog;
use Illuminate\Http\Request;

class InventoryController extends Controller {
    public function index() {
        $items = MenuItem::with('category')
            ->select('*')
            ->orderByRaw('(stock_quantity <= low_stock_threshold) DESC')
            ->orderBy('name')
            ->get()
            ->map(fn($i) => [...$i->toArray(), 'is_low_stock' => $i->isLowStock()]);
        return response()->json($items);
    }

    public function adjust(Request $request, MenuItem $menuItem) {
        $data = $request->validate([
            'quantity_change' => 'required|integer',
            'reason'          => 'required|string|max:255',app\Http\Middleware\RoleMiddleware.php
        ]);
        $before = $menuItem->stock_quantity;
        $after  = max(0, $before + $data['quantity_change']);
        $menuItem->update(['stock_quantity' => $after]);
        InventoryLog::create([
            'menu_item_id'    => $menuItem->id,
            'user_id'         => $request->user()->id,
            'type'            => $data['quantity_change'] > 0 ? 'restock' : 'adjustment',
            'quantity_change' => $data['quantity_change'],
            'quantity_before' => $before,
            'quantity_after'  => $after,
            'reason'          => $data['reason'],
        ]);
        return response()->json($menuItem);
    }

    public function bulkRestock(Request $request) {
        $data = $request->validate([
            'items'              => 'required|array',
            'items.*.id'         => 'required|exists:menu_items,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.reason'     => 'nullable|string',
        ]);
        foreach ($data['items'] as $line) {
            $item   = MenuItem::find($line['id']);
            $before = $item->stock_quantity;
            $item->increment('stock_quantity', $line['quantity']);
            InventoryLog::create([
                'menu_item_id'    => $item->id,
                'user_id'         => $request->user()->id,
                'type'            => 'restock',
                'quantity_change' => $line['quantity'],
                'quantity_before' => $before,
                'quantity_after'  => $before + $line['quantity'],
                'reason'          => $line['reason'] ?? 'Bulk restock',
            ]);
        }
        return response()->json(['message' => 'Bulk restock completed.']);
    }

    public function logs(MenuItem $menuItem) {
        return response()->json(
            $menuItem->inventoryLogs()->with('user')->orderByDesc('created_at')->paginate(20)
        );
    }
}

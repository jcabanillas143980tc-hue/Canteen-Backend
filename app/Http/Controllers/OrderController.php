<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller {
    public function index(Request $request) {
        $query = Order::with(['user', 'cashier', 'orderItems.menuItem']);
        if ($request->status)    $query->where('status', $request->status);
        if ($request->user_id)   $query->where('user_id', $request->user_id);
        if ($request->date_from) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->date_to)   $query->whereDate('created_at', '<=', $request->date_to);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,card,gcash',
            'notes'          => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $data) {
            $subtotal = 0;
            $orderLines = [];

            foreach ($data['items'] as $line) {
                $item = MenuItem::lockForUpdate()->findOrFail($line['menu_item_id']);
                if ($item->stock_quantity < $line['quantity']) {
                    abort(422, "Insufficient stock for {$item->name}");
                }
                $lineSub     = $item->price * $line['quantity'];
                $subtotal   += $lineSub;
                $orderLines[] = ['item' => $item, 'qty' => $line['quantity'], 'sub' => $lineSub];
            }

            $order = Order::create([
                'order_number'   => Order::generateOrderNumber(),
                'user_id'        => $request->user()->role === 'customer' ? $request->user()->id : null,
                'cashier_id'     => in_array($request->user()->role, ['admin','cashier']) ? $request->user()->id : null,
                'subtotal'       => $subtotal,
                'total_amount'   => $subtotal,
                'status'         => 'pending',
                'payment_method' => $data['payment_method'],
                'notes'          => $data['notes'] ?? null,
            ]);

            foreach ($orderLines as $line) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'menu_item_id' => $line['item']->id,
                    'quantity'     => $line['qty'],
                    'unit_price'   => $line['item']->price,
                    'subtotal'     => $line['sub'],
                ]);
                $line['item']->deductStock($line['qty'], $order->id);
            }

            return response()->json($order->load('orderItems.menuItem'), 201);
        });
    }

    public function show(Order $order) {
        return response()->json($order->load(['user', 'cashier', 'orderItems.menuItem']));
    }

    public function updateStatus(Request $request, Order $order) {
        $data = $request->validate([
            'status' => 'required|in:pending,preparing,ready,completed,cancelled'
        ]);
        $order->update($data);
        return response()->json($order->load('orderItems.menuItem'));
    }
}

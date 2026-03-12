<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller {
    public function summary(Request $request) {
    $from = $request->date_from ?? now()->startOfMonth()->toDateString();
    $to   = $request->date_to   ?? now()->toDateString();

    $total_sales  = (float) Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])->where('status','completed')->sum('total_amount');
    $total_orders = Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])->where('status','completed')->count();
    $average      = $total_orders > 0 ? round($total_sales / $total_orders, 2) : 0;
    $cancelled    = Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])->where('status','cancelled')->count();

    return response()->json([
        'total_sales'      => $total_sales,
        'total_orders'     => $total_orders,
        'average_order'    => $average,
        'cancelled_orders' => $cancelled,
    ]);
}

    public function dailySales(Request $request) {
        $days = $request->days ?? 30;
        $data = Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays($days))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        return response()->json($data);
    }

    public function weeklySales() {
        $data = Order::where('status','completed')
            ->where('created_at','>=', now()->subWeeks(8))
            ->select(DB::raw('YEARWEEK(created_at) as week'), DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('week')->orderBy('week')->get();
        return response()->json($data);
    }

    public function topItems(Request $request) {
        $limit = $request->limit ?? 10;
        $data  = OrderItem::with('menuItem.category')
            ->select('menu_item_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('menu_item_id')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();
        return response()->json($data);
    }

    public function categoryBreakdown(Request $request) {
        $from = $request->date_from ?? now()->startOfMonth()->toDateString();
        $to   = $request->date_to   ?? now()->toDateString();
        $data = OrderItem::join('menu_items','order_items.menu_item_id','=','menu_items.id')
            ->join('categories','menu_items.category_id','=','categories.id')
            ->join('orders','order_items.order_id','=','orders.id')
            ->where('orders.status','completed')
            ->whereBetween(DB::raw('DATE(orders.created_at)'), [$from, $to])
            ->select('categories.name as category', DB::raw('SUM(order_items.subtotal) as revenue'), DB::raw('SUM(order_items.quantity) as quantity'))
            ->groupBy('categories.name')
            ->orderByDesc('revenue')
            ->get();
        return response()->json($data);
    }
}
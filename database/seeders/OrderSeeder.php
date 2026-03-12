<?php
namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OrderSeeder extends Seeder {
    public function run(): void {
        $menuItems = MenuItem::all();
        $customers = User::where('role', 'customer')->get();
        $cashiers  = User::where('role', 'cashier')->get();
        $statuses  = ['completed', 'completed', 'completed', 'cancelled', 'pending'];

        for ($i = 0; $i < 200; $i++) {
            $customer  = $customers->random();
            $cashier   = $cashiers->random();
            $itemCount = rand(1, 5);
            $selected  = $menuItems->random($itemCount);
            $subtotal  = 0;
           $createdAt = Carbon::now()->subDays(rand(0, 29))->subHours(rand(0, 23));
            $status    = $statuses[array_rand($statuses)];

            $order = Order::create([
                'order_number'   => Order::generateOrderNumber(),
                'user_id'        => $customer->id,
                'cashier_id'     => $cashier->id,
                'subtotal'       => 0,
                'total_amount'   => 0,
                'status'         => $status,
                'payment_method' => ['cash','card','gcash'][rand(0,2)],
                'created_at'     => $createdAt,
                'updated_at'     => $createdAt,
            ]);

            foreach ($selected as $menuItem) {
                $qty      = rand(1, 3);
                $itemSub  = $menuItem->price * $qty;
                $subtotal += $itemSub;

                OrderItem::create([
                    'order_id'     => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'quantity'     => $qty,
                    'unit_price'   => $menuItem->price,
                    'subtotal'     => $itemSub,
                ]);
            }

            $order->update(['subtotal' => $subtotal, 'total_amount' => $subtotal]);
        }
    }
}
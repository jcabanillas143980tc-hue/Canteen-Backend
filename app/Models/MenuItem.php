<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;   
use App\Models\InventoryLog;

class MenuItem extends Model {
    protected $fillable = [
        'category_id','name','description','price',
        'image','stock_quantity','low_stock_threshold','is_available'
    ];
    protected $casts = [
        'price'               => 'decimal:2',
        'is_available'        => 'boolean',
        'stock_quantity'      => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    public function category()      { return $this->belongsTo(Category::class); }
    public function orderItems()    { return $this->hasMany(OrderItem::class); }
    public function inventoryLogs() { return $this->hasMany(InventoryLog::class); }

    public function isLowStock(): bool {
        return $this->stock_quantity <= $this->low_stock_threshold;
    }

    // Deduct stock and log it
    public function deductStock(int $qty, int $orderId = null): void {
        $before = $this->stock_quantity;
        $this->decrement('stock_quantity', $qty);
        InventoryLog::create([
            'menu_item_id'    => $this->id,
            'type'            => 'order',
            'quantity_change' => -$qty,
            'quantity_before' => $before,
            'quantity_after'  => $before - $qty,
            'reason'          => $orderId ? "Order #{$orderId}" : 'Order deduction',
        ]);
    }
}
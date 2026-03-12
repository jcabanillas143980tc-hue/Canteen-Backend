<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem; // ← add this
use App\Models\User;      // ← add this

class Order extends Model {
    protected $fillable = [
        'order_number','user_id','cashier_id',
        'subtotal','total_amount','status','payment_method','notes'
    ];
    protected $casts = [
        'subtotal'     => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user()       { return $this->belongsTo(User::class); }
    public function cashier()    { return $this->belongsTo(User::class, 'cashier_id'); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    // Generate unique order number like ORD-20240101-0001
    public static function generateOrderNumber(): string {
        $prefix = 'ORD-' . now()->format('Ymd') . '-';
        $last   = static::where('order_number', 'like', $prefix . '%')
                        ->orderByDesc('id')->first();
        $seq    = $last ? (int) substr($last->order_number, -4) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}

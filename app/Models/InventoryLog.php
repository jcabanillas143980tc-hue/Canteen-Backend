<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model {
    protected $fillable = [
        'menu_item_id','user_id','type',
        'quantity_change','quantity_before','quantity_after','reason'
    ];

    public function menuItem() { return $this->belongsTo(MenuItem::class); }
    public function user()     { return $this->belongsTo(User::class); }
}
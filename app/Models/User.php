<?php
// ==================== User.php ====================
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Order;

class User extends Authenticatable {
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function orders()     { return $this->hasMany(Order::class); }
    public function cashierOrders() { return $this->hasMany(Order::class, 'cashier_id'); }
    public function isAdmin()    { return $this->role === 'admin'; }
    public function isCashier()  { return $this->role === 'cashier'; }
    public function isCustomer() { return $this->role === 'customer'; }
}

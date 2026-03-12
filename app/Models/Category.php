<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\MenuItem;

class Category extends Model {
    protected $fillable = ['name', 'slug', 'icon', 'is_active'];
    protected $casts    = ['is_active' => 'boolean'];

    protected static function boot() {
        parent::boot();
        static::creating(fn($c) => $c->slug = Str::slug($c->name));
    }

    public function menuItems() { return $this->hasMany(MenuItem::class); }
}
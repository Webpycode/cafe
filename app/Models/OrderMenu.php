<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderMenu extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id', 'menu_id', 'count', 'price'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'menu_id',
        'order_id',
    ];
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
    public function order()
{
    return $this->belongsTo(Order::class);
}
}
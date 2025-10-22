<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkShift extends Model
{
    use HasFactory;
    protected $guarded=[];
//svyazi
    public function workers()
    {
        return $this->belongsToMany(User::class);
    }
    public function orders()
    {
        return $this->hasManyThrough(Order::class);
    }
}

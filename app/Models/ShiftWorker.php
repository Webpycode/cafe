<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShiftWorker extends Model
{
    use HasFactory;
//связи
    protected $fillable = [
        'user_id',
        'work_shift_id'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

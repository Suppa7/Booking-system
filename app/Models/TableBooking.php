<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableBooking extends Model
{
    /**
     * 
     * 
     * @var array
     */
    public $fillable = [
        'name',
        'date',
        'time',
        'phone',
        'table_type',
        'status',
        'user_id', 
    ];

    public function menu()
    {
        return $this->hasMany(Menu::class,'table_booking_id','id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }
}

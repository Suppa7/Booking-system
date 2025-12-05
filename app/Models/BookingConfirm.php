<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingConfirm extends Model
{
    /**
     * 
     * 
     * @var array
     */
    public $fillable = [
        'table_booking_id',
        'status',
    ];
}

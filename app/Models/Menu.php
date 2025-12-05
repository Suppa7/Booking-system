<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /**
     * 
     * 
     * @var array
     */
    public $fillable = [
        'table_booking_id',
        'menu_list_id',
        'amount'
    ];

    public function menu_list()
    {
        return $this->belongsTo(MenuList::class);
    }
}

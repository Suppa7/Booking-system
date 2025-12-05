<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuList extends Model
{
    /**
     * 
     * 
     * @var array
     */
    public $fillable = [
        'menu_name',
        'menu_price',
        'category'
    ];
}

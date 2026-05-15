<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{

    // Cafe Menu
    protected $fillable=[
        'item_name',
        'category', // Hot Brew, Cold Drinks, Milkshake, Sweets
        'price',
        'description', // nullable
        'availability' // Available, Out of Stock
    ];
}

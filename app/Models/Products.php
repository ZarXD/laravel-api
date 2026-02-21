<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $fillable = [
        'code', 
        'products_name', 
        'price', 
        'stock', 
        'image', 
        'description', 
        'category', 
        'rating', 
        'expired_date'
    ];
}

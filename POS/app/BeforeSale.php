<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BeforeSale extends Model
{
    protected $fillable = [
        'salling_price', 'stock'
    ];
}

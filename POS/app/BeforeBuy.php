<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BeforeBuy extends Model
{
    protected $fillable = [
        'buying_price', 'stock'
    ];
}

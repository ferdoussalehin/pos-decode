<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BuyingDue extends Model
{
    protected $fillable = [
        'paid','due','updated_at'
    ];
}

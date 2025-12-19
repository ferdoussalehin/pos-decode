<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Buy extends Model
{
    protected $fillable = [
        'supplier_id', 'user_id','updated_at','paid','due'
    ];
}

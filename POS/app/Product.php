<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'subcategory_id', 'supplier_id', 'employee_id', 'product_name','product_model','store_place','buying_price','selling_price','buying_date','expire_date','product_image','stock','bar_code'
    ];
}

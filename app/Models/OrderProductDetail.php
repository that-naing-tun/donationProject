<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OrderProductDetail extends Pivot
{
    protected $table = 'order_product_detail';

    // Define any additional fields or methods for the pivot table if needed
    protected $fillable = ['order_id', 'product_id', 'quantity', 'price'];
}

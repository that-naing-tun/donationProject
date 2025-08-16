<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'status', 'total'];

    // Order belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Order has many products through the pivot table
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product_detail')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }
}

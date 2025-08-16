<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description', 'price'];

    // Product belongs to many users through orders
    public function users()
    {
        return $this->belongsToMany(User::class, 'order_product_detail')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }
}

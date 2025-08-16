<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'payment_method',
        'transaction_id',
        'amount',
        'currency',
        'status',
        'user_id',
    ];

    // Define relationship to the User model (if you have a User model)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

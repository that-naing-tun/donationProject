<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommonTable extends Model
{
    protected $fillable = [
        'type',
        'key',
        'value',
        'label',
        'description',
        'sort_order'
    ];
}

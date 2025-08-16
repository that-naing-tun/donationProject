<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ward extends Model
{
    use HasFactory;

    protected $guarded = false;

    public function township(): BelongsTo
    {
        return $this->belongsTo(Township::class, 'township_id', 'id');
    }

    public function streets(): HasMany
    {
        return $this->hasMany(Street::class, 'ward_id', 'id');
    }
}

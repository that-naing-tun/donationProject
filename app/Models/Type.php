<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Type extends Model
{
    use HasFactory;
    const IMAGE = 1;
    const VIDEO = 2;
    const DOCUMENT = 3;
    protected $guarded = false;

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'type_id', 'id');
    }
    public function medias(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'type_id', 'id');
    }

    public function withdraws(): HasMany
    {
        return $this->hasMany(Withdraw::class, 'type_id', 'id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'type_id', 'id');
    }
}

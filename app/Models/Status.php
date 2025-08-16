<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    protected $guarded = false;

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'status_id', 'id');
    }
    
    public function charities(): HasMany
    {
        return $this->hasMany(Charity::class, 'status_id', 'id');
    }
    
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'status_id', 'id');
    }
    
    public function withdraws(): HasMany
    {
        return $this->hasMany(Withdraw::class, 'status_id', 'id');
    }
    
    public function transitions(): HasMany
    {
        return $this->hasMany(Transition::class, 'status_id', 'id');
    }
}

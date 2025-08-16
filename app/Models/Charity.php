<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Charity extends Model
{
    use HasFactory;
    protected $guarded = false;
    protected $casts = [
        'established_date' => 'date',
    ];


    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'charity_user', 'charity_id', 'user_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function campaigns(): BelongsToMany
    {
        return $this->belongsToMany(Campaign::class, 'campaign_charity');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id', 'id');
    }
    //CampaignCharity
    public function campaignCharity()
    {
        return $this->hasMany(CampaignCharity::class, 'charity_id', 'id');
    }
    public function medias(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}

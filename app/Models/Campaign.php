<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Campaign extends Model
{
    use HasFactory;
    protected $guarded = false;

    public function medias(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    public function charities()
    {
        return $this->belongsToMany(Charity::class, 'campaign_charity');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'campaign_id', 'id');
    }

    public function withdraws()
    {
        return $this->hasMany(Withdraw::class, 'campaign_id', 'id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'type_id', 'id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id', 'id');
    }

    public function scopeValidStatus($query)
    {
        return $query->whereIn('status_id', [ 3, 8]);
    }

    public function scopeOfType($query, $typeId)
    {
        return $query->where('type_id', $typeId);
    }

    public function scopeFeatured($query)
    {
        return $query->whereRaw('current_amount >= goal_amount * 0.5')
                    ->orderByRaw('current_amount / goal_amount DESC');
    }

    public function scopeAlphabetical($query)
    {
        return $query->orderBy('title');
    }


    //CampaignCharity
    public function campaignCharity()
    {
        return $this->hasMany(CampaignCharity::class, 'campaign_id', 'id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(CampaignUpdate::class);
    }

}

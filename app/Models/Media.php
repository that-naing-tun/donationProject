<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Media extends Model
{
    use HasFactory;
    protected $guarded = false;

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'type_id', 'id');
    }
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'mediable_id', 'id');
    }
    public function charity(): BelongsTo
    {
        return $this->belongsTo(Charity::class, 'mediable_id', 'id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mediable_id', 'id');
    }
    public function campaignUpdate(): BelongsTo
    {
        return $this->belongsTo(CampaignUpdate::class, 'mediable_id', 'id');
    }
    public function donations(): BelongsTo
    {
        return $this->belongsTo(Donation::class, 'mediable_id', 'id');
    }

}

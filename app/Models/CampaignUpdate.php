<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CampaignUpdate extends Model
{
    protected $guarded = false;

    public function campaigns(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function medias(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(CommonTable::class, 'type_id', 'id');
    }
}

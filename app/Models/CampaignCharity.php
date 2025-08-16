<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CampaignCharity extends Model
{
    protected $table = 'campaign_charity';
    use HasFactory;
    protected $guarded = false;

    //campaign
    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id', 'id');
    }
    //charity
    public function charity()
    {
        return $this->belongsTo(Charity::class, 'charity_id', 'id');
    }
}

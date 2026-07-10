<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlashSaleCampaign extends Model
{
    protected $table = 'flash_sale_campaigns';

    protected $fillable = [
        'date',
        'slot_id',
        'status',
    ];

    public function slot(): BelongsTo
    {
        return $this->belongsTo(FlashSaleSlot::class, 'slot_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(FlashSaleProduct::class, 'campaign_id');
    }
}

<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlashSaleSlot extends Model
{
    protected $table = 'flash_sale_slots';

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
    ];

    public function campaigns(): HasMany
    {
        return $this->hasMany(FlashSaleCampaign::class, 'slot_id');
    }

    public function hasOverlap($startTime, $endTime): bool
    {
        $start = Carbon::parse($startTime)->format('H:i:s');
        $end = Carbon::parse($endTime)->format('H:i:s');
        $currentStart = Carbon::parse($this->start_time)->format('H:i:s');
        $currentEnd = Carbon::parse($this->end_time)->format('H:i:s');

        return $currentStart < $end && $currentEnd > $start;
    }
}

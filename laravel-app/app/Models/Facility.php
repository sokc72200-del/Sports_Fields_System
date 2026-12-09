<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['sports_center_id', 'sport_type_id', 'name', 'description', 'status'])]
class Facility extends Model
{
    public function sportsCenter(): BelongsTo
    {
        return $this->belongsTo(SportsCenter::class);
    }

    public function sportType(): BelongsTo
    {
        return $this->belongsTo(SportsType::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function maintenance(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    public function pricingRules(): HasMany
    {
        return $this->hasMany(PricingRule::class);
    }
}

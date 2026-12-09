<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'address', 'phone', 'status'])]
class SportsCenter extends Model
{
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'center_user')
            ->withPivot('center_role')
            ->withTimestamps();
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }
}

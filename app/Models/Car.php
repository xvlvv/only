<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Car extends Model
{
    use HasFactory;

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class);
    }

    public function driver(): HasOne
    {
        return $this->hasOne(User::class);
    }
}

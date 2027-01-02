<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'dealer_id',
        'brand',
        'model',
        'manufacture_year',
        'price',
        'mileage',
        'transmission',
        'fuel_type',
        'engine_capacity',
        'condition',
        'location',
        'description',
        'status',
        // 'reviewed_by',
        // 'reviewed_at',
        // 'rejection_reason'
    ];

    public function dealer(): BelongsTo
    {
        return $this->belongsTo(Dealer::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class);
    }
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'price' => 'decimal:2',
        ];
    }
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
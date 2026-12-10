<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WasteType extends Model
{
    use HasFactory;

    protected $fillable = [
        'waste_category_id',
        'name',
        'points_per_kg',
        'description',
        'is_active',
    ];

    protected $casts = [
        'points_per_kg' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            WasteCategory::class,
            'waste_category_id'
        );
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }
}

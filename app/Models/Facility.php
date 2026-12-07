<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'zone_id',
        'name',
        'slug',
        'description',
        'coord_x',
        'coord_y',
        'open_hours',
        'is_accessible',
        'is_active',
        'tags',
    ];

    protected $casts = [
        'coord_x' => 'float',
        'coord_y' => 'float',
        'is_accessible' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
}

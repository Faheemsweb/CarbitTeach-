<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'headline',
        'subtitle',
        'banner_image',
        'ends_at',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'ends_at' => 'datetime',
    ];

    // Add this for image URL
    public function getImageUrlAttribute()
    {
        if ($this->banner_image) {
            return asset('storage/' . $this->banner_image);
        }
        return null;
    }

    // Scope for active banners
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

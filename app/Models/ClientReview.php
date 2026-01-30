<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClientReview extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'client_reviews';

    protected $fillable = [
        'image',
        'review',
        'client_name',
        'client_position',
        'company',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'image_url',
        'short_review',
        'display_info',
    ];

    // Accessors
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-avatar.png');
    }

    public function getShortReviewAttribute()
    {
        if ($this->review) {
            return strlen($this->review) > 100
                ? substr($this->review, 0, 100) . '...'
                : $this->review;
        }
        return 'No review';
    }

    public function getDisplayInfoAttribute()
    {
        $info = $this->client_name;

        if ($this->client_position) {
            $info .= ', ' . $this->client_position;
        }

        if ($this->company) {
            $info .= ' at ' . $this->company;
        }

        return $info;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    // Validation rules
    public static function rules($id = null)
    {
        return [
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'review' => 'required|string|min:10|max:1000',
            'client_name' => 'required|string|max:255',
            'client_position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ];
    }
}

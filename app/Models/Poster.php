<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Poster extends Model
{
    use HasFactory;

    protected $table = 'posters';

    protected $fillable = [
        'image',
        'text',
        'subtext',
    ];

    protected $appends = [
        'image_url',
        'display_text',
    ];

    // Accessors
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-poster.jpg');
    }

    public function getDisplayTextAttribute()
    {
        if ($this->text && $this->subtext) {
            return $this->text . ' - ' . $this->subtext;
        } elseif ($this->text) {
            return $this->text;
        } elseif ($this->subtext) {
            return $this->subtext;
        }
        return 'No Text';
    }

    // Scopes
    public function scopeWithText($query)
    {
        return $query->whereNotNull('text');
    }

    public function scopeWithSubtext($query)
    {
        return $query->whereNotNull('subtext');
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
            'text' => 'nullable|string|max:255',
            'subtext' => 'nullable|string|max:255',
        ];
    }
}

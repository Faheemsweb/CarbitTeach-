<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deal extends Model
{
    use HasFactory;

    protected $table = 'deals';

    protected $fillable = [
        'product_id',
        'deal_date',
        'is_active',
    ];

    protected $casts = [
        'deal_date' => 'date',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'status',
        'formatted_date',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Accessors
    public function getStatusAttribute()
    {
        if (!$this->is_active) {
            return 'Inactive';
        }

        $today = now()->format('Y-m-d');
        $dealDate = $this->deal_date ? $this->deal_date->format('Y-m-d') : null;

        if (!$dealDate) {
            return 'Active (No Date)';
        }

        if ($dealDate === $today) {
            return 'Active Today';
        } elseif ($dealDate > $today) {
            return 'Upcoming';
        } else {
            return 'Expired';
        }
    }

    public function getFormattedDateAttribute()
    {
        return $this->deal_date ? $this->deal_date->format('M d, Y') : 'No Date Set';
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('deal_date', now()->format('Y-m-d'));
    }

    public function scopeUpcoming($query)
    {
        return $query->whereDate('deal_date', '>', now()->format('Y-m-d'));
    }

    public function scopeExpired($query)
    {
        return $query->whereDate('deal_date', '<', now()->format('Y-m-d'));
    }
}

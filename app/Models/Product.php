<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'brand_id',
        'category_id',
        'short_description',
        'description',
        'processor',
        'processor_generation',
        'ram_size',
        'ram_type',
        'storage_type',
        'storage_capacity',
        'graphics_card',
        'screen_size',
        'screen_resolution',
        'operating_system',
        'battery_life',
        'weight',
        'color',
        'base_price',
        'selling_price',
        'compare_price',
        'stock_quantity',
        'low_stock_threshold',
        'is_featured',
        'is_special',
        'is_active',
        'front_image',
        'back_image',
        'gallery_images',
        'storage_upgrade_options',
        'ram_upgrade_options',
        'configurable_attributes',
        'base_configuration'
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'storage_upgrade_options' => 'array',
        'ram_upgrade_options' => 'array',
        'configurable_attributes' => 'array',
        'base_configuration' => 'array',
        'base_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_special' => 'boolean',
        'is_active' => 'boolean',
        'stock_quantity' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    // Relationships
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Accessors
    public function getGalleryImagesAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function getStorageUpgradeOptionsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function getRamUpgradeOptionsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function getConfigurableAttributesAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function getBaseConfigurationAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    // Mutators
    public function setGalleryImagesAttribute($value)
    {
        $this->attributes['gallery_images'] = $value ? json_encode($value) : null;
    }

    public function setStorageUpgradeOptionsAttribute($value)
    {
        $this->attributes['storage_upgrade_options'] = $value ? json_encode($value) : null;
    }

    public function setRamUpgradeOptionsAttribute($value)
    {
        $this->attributes['ram_upgrade_options'] = $value ? json_encode($value) : null;
    }

    public function setConfigurableAttributesAttribute($value)
    {
        $this->attributes['configurable_attributes'] = $value ? json_encode($value) : null;
    }

    public function setBaseConfigurationAttribute($value)
    {
        $this->attributes['base_configuration'] = $value ? json_encode($value) : null;
    }

    // Slug generation
    public static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = \Str::slug($product->name);
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name') && empty($product->slug)) {
                $product->slug = \Str::slug($product->name);
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeSpecial($query)
    {
        return $query->where('is_special', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeLowStock($query)
    {
        return $query->where('stock_quantity', '<=', \DB::raw('low_stock_threshold'))
                    ->where('stock_quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', '<=', 0);
    }

    /**
     * Get the brand that owns the product.
     */
 
}

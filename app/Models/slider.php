<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $table = 'sliders';

    protected $fillable = [
        'small_title',
        'main_title',
        'description',
        'starting_price',
        'button_text',
        'button_link',
        'image',
        'is_active',
        'position'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Haircut extends Model
{
    protected $fillable = [
        'name',
        'style',
        'description',
        'image_url',
        'price',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];
}

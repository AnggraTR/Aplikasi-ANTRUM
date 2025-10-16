<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'code',
        'name',
        'description',
        'hours',
        'location',
        'categories',
        'icon',
        'gradient',
        'is_active',
    ];

    protected $casts = [
        'categories' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
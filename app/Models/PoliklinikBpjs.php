<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoliklinikBpjs extends Model
{
    protected $table = 'poliklinik_bpjs';

    protected $fillable = [
        'clinic_slug',
        'clinic_name',
        'clinic_icon',
        'clinic_gradient',
        'doctor_name',
        'schedule',
        'type',
        'quota_total',
        'quota_remaining',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
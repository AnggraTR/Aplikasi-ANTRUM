<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    protected $table = 'queues';

    protected $fillable = [
        'ticket',
        'service_id',
        'loket_id',
        'doctor_name',
        'jaminan',
        'status',
        'called_at',
        'cancelled_at',
        'recall_count',
    ];

    protected $casts = [
        'called_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];
}
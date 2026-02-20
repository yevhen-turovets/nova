<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiagnosticsLog extends Model
{
    protected $fillable = [
        'created_on',
        'level',
        'author_service',
        'short_message',
        'full_message',
    ];

    protected $casts = [
        'created_on' => 'datetime',
    ];
}
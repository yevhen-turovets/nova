<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailPlaceholder extends Model
{
    protected $fillable = [
        'placeholder_name',
        'placeholder_code'
    ];
}

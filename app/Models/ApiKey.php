<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiKey extends Model
{
    protected $fillable = ['key', 'description', 'is_active', 'brand_id', 'allowed_domains', 'created_at']; // Added allowed_domains

    protected $casts = [
        'allowed_domains' => 'array', // Cast allowed_domains to array
    ];

    protected static function booted()
    {
        static::creating(function ($apiKey) {
            if (empty($apiKey->key)) {
                $apiKey->key = self::generateKey();
            }
        });
    }

    public static function generateKey($length = 64)
    {
        $characters = '23456789ABCDEFGHJKMNPQRSTUVWXYZ'; // Allowed characters
        $key = '';
        $maxIndex = strlen($characters) - 1;

        for ($i = 0; $i < $length; $i++) {
            $key .= $characters[random_int(0, $maxIndex)];
        }

        return $key;
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}

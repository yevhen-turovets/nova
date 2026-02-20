<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name',
        'code',
        'flag',
        'tax'
    ];

    protected $visible = ['id', 'name', 'code', 'flag', 'tax'];


    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function cities()
    {
        return $this->hasMany(City::class, 'country_code', 'code');
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}

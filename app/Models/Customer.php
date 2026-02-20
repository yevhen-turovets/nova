<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;


class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'country',
        'province',
        'city',
        'post_code',
        'billing_address_line1',
        'billing_address_line2',
        'customer_type',
        'total_spent',
        'readable_id',
        'email',
        'brand_id',
        'phone_number',
        'country_id',
        'billing_address'
    ];

    protected $appends = ['full_name'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($customer) {
            $customer->readable_id = self::generateReadableId($customer);
            if (is_null($customer->brand_id)) {
                $customer->brand_id = session('selected_brand');
            }
        });
    }

    public static function generateReadableId($customer)
    {
        $brand = $customer->orders()->first();
        $brandIdentifier = 'NGTX';
        $date = now();
        $randomString = strtoupper(Str::random(5));

        return sprintf('%s-%s-%s%s-%s', $brandIdentifier, $date->year, $date->format('m'), $date->format('d'), $randomString);
    }

    public function scopeCountWithOrdersForPeriod(Builder $query, $start, $end)
    {
        return $query->whereHas('orders', function ($query) use ($start, $end) {
            $query->when(session('selected_brand'), function ($query, $brandId) {
                $query->where('brand_id', $brandId);
            })->whereBetween('created_at', [$start, $end]);
        });
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function calculateTotalSpent()
    {
        $this->total_spent = $this->orders()
            ->whereHas('status', function ($query) {
                $query->whereIn('superstatus', ['new', 'in_progress', 'completed']);
            })
            ->whereHas('payments', function ($query) {
                $query->where('status', 'completed');
            })
            ->sum('total_amount');
        $this->save();
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function countryData()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function getBillingAddressAttribute()
    {
        return "{$this->billing_address_line1} {$this->billing_address_line2}";
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

}

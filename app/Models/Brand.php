<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Nova\Actions\Actionable;
use Illuminate\Support\Facades\Validator;
use App\Helpers\CountryHelper;

class Brand extends Model
{
    use Actionable, SoftDeletes;

    protected $fillable = [
        'full_name',
        'org_type',
        'citizenship',
        'tax_id',
        'admin_id',
        'business_name',
        'business_description',
        'company_name',
        'company_address',
        'company_tax_id',
        'country_of_incorporation',
        'business_website',
        'business_logo',
        'business_logo_small',
        'theme_color',
        'email_signature_template',
        'tax_class_id',
        'acronym',
        'contact_number',
        'admin_email',
        'payment_provider_id'
    ];

    protected $visible = ['id', 'contact_number', 'company_name', 'business_name','company_address', 'business_website', 'policy', 'admin_email', 'logo', 'logo_small', 'business_logo', 'business_logo_small', 'theme_color',];

    protected $appends = ['logo', 'logo_small'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function paymentProvider()
    {
        return $this->belongsTo(PaymentProvider::class, 'payment_provider_id');
    }

    public function additionalPaymentProviders()
    {
        return $this->belongsToMany(PaymentProvider::class, 'additional_payment_providers');
    }

    public function getLogoAttribute()
    {
        return $this->business_logo ? asset("/storage/$this->business_logo") : asset('images/logo-normal.png');
    }

    public function getLogoSmallAttribute()
    {
        return $this->business_logo_small ? asset("/storage/$this->business_logo_small") : asset('images/logo-small.svg');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($brand) {
            $brand->products()->each(function ($product) {
                $product->delete();
            });

            $brand->categories()->each(function ($category) use ($brand) {
                $category->subcategories()->each(function ($subcategory) {
                    $subcategory->delete();
                });

                if ($brand->isForceDeleting()) {
                    $category->products()->forceDelete();
                    $category->subcategories()->forceDelete();
                } else {
                    $category->products()->each(function ($product) {
                        $product->delete();
                    });
                }

                $category->delete();
            });
        });
    }
}

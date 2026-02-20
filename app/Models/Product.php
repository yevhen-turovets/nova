<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Nova\Actions\Actionable;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class Product extends Model implements HasMedia
{
    use Actionable, SoftDeletes, InteractsWithMedia;

    const COMMISSION_TYPE_PERCENTAGE = 'percentage';
    const COMMISSION_TYPE_FIXED = 'fixed';
    
    const STOCK_STATUS_TYPE_IN_STOCK = 'in_stock';
    const STOCK_STATUS_TYPE_OUT_OF_STOCK = 'out_of_stock';
    const STOCK_STATUS_TYPE_DISABLED = 'disabled';
    const STOCK_STATUS_TYPE_DRAFT = 'draft';

    protected $fillable = [
        'name',
        'price',
        'brand_id',
        'sku',
        'link',
        'long_description',
        'short_description',
        'icon',
        'is_taxable',
        'tax_class',
        'stock_status',
        'limit_per_order',
        'customisation_form_id',
        'login_form_id',
        'commission_amount',
        'commission_type'
    ];

    public static array $commissionTypes = [
        'fixed' => 'Fixed',
        'percentage' => 'Percentage'
    ];

    protected $casts = [
        'is_taxable' => 'boolean',
        'limit_per_order' => 'boolean',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class)->withPivot('quantity', 'price');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }

    public function customisationForm()
    {
        return $this->belongsTo(CustomisationForm::class, 'customisation_form_id');
    }

    public function loginForm()
    {
        return $this->belongsTo(CustomisationForm::class, 'login_form_id');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(130)
            ->height(130);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('main')->singleFile();
        $this->addMediaCollection('my_multi_collection');
    }

    public function getCommissionAmount()
    {

        if ($this->commission_amount > 0 && $this->stock_status === self::STOCK_STATUS_TYPE_IN_STOCK) {
            if ($this->commission_type === self::COMMISSION_TYPE_PERCENTAGE) {
                return round((($this->price * $this->commission_amount) / 100), 2);
            }
            return $this->commission_amount;
        }

        $category = $this->categories->first();

        if (!$category) {
            return 0;
        }

        $categoryAmount = 0;
        while ($category) {
            if ($category->commission_amount > 0 && $category->status === Category::STATUS_TYPE_ENABLED) {
                if ($category->commission_type === self::COMMISSION_TYPE_PERCENTAGE) {
                    $categoryAmount = round(($this->price * $category->commission_amount) / 100, 2);
                } else {
                    $categoryAmount = $category->commission_amount;
                }
                break;
            }
            $category = $category->parent;
        }

        return $categoryAmount;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (is_null($product->brand_id)) {
                $product->brand_id = session('selected_brand');
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'product_price',
        'customization_form_content',
        'login_form_content', // Added for login form data
        'seller_commission',
        'product_options'
    ];

    public function getCustomizationFormContentJsonAttribute()
    {
        return $this->getAttributes()['customization_form_content'] ?? null;
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function getCustomizationOptionsPriceAttribute()
    {
        $customizationOptionsPrice = 0;

        $content = $this->customization_form_content ?? [];

        foreach ($content as $key => $value) {
            if (is_array($value)) {
                $appliedFiltersPrice = 0;
                foreach ($value as $info => $selected) {
                    if ($selected) {
                        $arrInfo = explode('|', $info);
                        $price = $arrInfo[1] ?? 0;
                        $appliedFiltersPrice += (float)$price;
                    }
                }
                $customizationOptionsPrice += $appliedFiltersPrice;
            } else {
                $arrInfo = explode('|', $value);
                $price = $arrInfo[1] ?? 0;
                $customizationOptionsPrice += (float)$price;
            }
        }
        $customizationOptionsPrice *= $this->qty;

        return round($customizationOptionsPrice, 2);
    }

    public function calculateCustomizationOptionsCommission()
    {
        $customizationOptionsCommission = 0;
        $content = $this->customization_form_content ?? [];
        foreach ($content as $key => $value) {
            if (is_array($value)) {
                foreach ($value as $info => $selected) {
                    if ($selected) {
                        $arrInfo = explode('|', $info);
                        $price = $arrInfo[1] ?? 0;
                        $modifier = $arrInfo[2] ?? null;
                        if ($modifier) {
                            if (strpos($modifier, '%') !== false) {
                                $percentage = (float)str_replace('%', '', $modifier);
                                if ($price > 0 && $percentage > 0) {
                                    $customizationOptionsCommission += round(($price * $percentage) / 100, 2);
                                }
                            } else {
                                $modifier = (float)filter_var($modifier, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                                if ($modifier > 0) {
                                    $customizationOptionsCommission += $modifier;
                                }
                            }
                        }
                    }
                }
            } else {
                $arrInfo = explode('|', $value);
                $price = $arrInfo[1] ?? 0;
                $modifier = $arrInfo[2] ?? null;

                if ($modifier) {
                    if (strpos($modifier, '%') !== false) {
                        $percentage = (float)str_replace('%', '', $modifier);
                        if ($price > 0 && $percentage > 0) {
                            $customizationOptionsCommission += round(($price * $percentage) / 100, 2);
                        }
                    } else {
                        $modifier = (float)filter_var($modifier, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                        if ($modifier > 0) {
                            $customizationOptionsCommission += $modifier;
                        }
                    }
                }
            }
        }

        $customizationOptionsCommission *= $this->qty;
        return round($customizationOptionsCommission, 2);

    }

    public function getSelectedCustomizationsArray()
    {
        $content = $this->customization_form_content ?? [];
        $customizations = [];

        foreach ($content as $key => $value) {
            if (is_array($value)) {
                foreach ($value as $info => $selected) {
                    if ($selected) {
                        $arrInfo = explode('|', $info);
                        $price = $arrInfo[1] ?? 0;
                        if ($price) {
                            $customizations[$arrInfo[0]] = $price;
                        }
                    }
                }
            } else {
                $arrInfo = explode('|', $value);
                $price = $arrInfo[1] ?? 0;
                if ($price) {
                    $customizations[$arrInfo[0]] = $price;
                }
            }
        }

        return $customizations;
    }

    public function getTotalPriceAttribute()
    {
        return ($this->product_price * $this->qty) + $this->customization_options_price;
    }

    protected function casts(): array
    {
        return [
            'customization_form_content' => 'array',
            'product_options' => 'array'
        ];
    }

}

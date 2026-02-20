<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class CustomisationForm extends Model
{
    protected $fillable = [
        'title',
        'form_category',
        'form_status',
        'json',
        'brand_id'
    ];

    protected $casts = [
        'json' => 'array',
    ];

    public function getAssignedProducts()
    {
        $productName = Product::where('customisation_form_id', $this->id)
            ->value('name');

        return $productName;
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->json)) {
                $model->json = json_encode((object)[], JSON_FORCE_OBJECT);
            }
        });

        static::updating(function ($model) {
            $model->updated_at = now();
        });
    
        static::updated(function ($model) {
            Log::info("CustomisationForm updated! New updated_at:", ['updated_at' => $model->updated_at]);
        });
    }
}

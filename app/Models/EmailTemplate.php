<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'name',
        'active',
        'parent_id',
        'smtp_account_id',
        'email_subject',
        'email_bcc',
        'email_attachments',
        'custom_restriction',
        'html_heading',
        'html_main_section',
        'html_bottom_section',
    ];

    public function smtpAccount()
    {
        return $this->belongsTo(SmtpAccount::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'email_template_category');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'email_template_product');
    }

    public function orderStatuses()
    {
        return $this->belongsToMany(OrderStatus::class, 'email_template_order_status');
    }

    public function parentTemplate()
    {
        return $this->belongsTo(EmailTemplate::class, 'parent_id');
    }

    public function getSection($section)
    {
        if ($this->$section) {
            return $this->$section;
        }

        if ($this->parentTemplate) {
            return $this->parentTemplate->getSection($section);
        }

        return null;
    }

    public function getAllSubcategoryIds($templateId)
    {
        $subcategories = $this->where('parent_id', $templateId)->get();
        $ids = [];

        foreach ($subcategories as $subcategory) {
            $ids[] = $subcategory->id;
            $ids = array_merge($ids, $this->getAllSubcategoryIds($subcategory->id));
        }

        return $ids;
    }

    public function getAllSubcategoriesWithChildren($templateId)
    {
        $subcategories = $this->where('parent_id', $templateId)->get();
        $result = [];

        foreach ($subcategories as $subcategory) {
            $children = $this->getAllSubcategoriesWithChildren($subcategory->id);

            $result[] = [
                'id' => $subcategory->id,
                'name' => $subcategory->name,
                'depth' => $subcategory->depth,
                'children' => $children
            ];
        }

        return $result;
    }

    public function subcategories()
    {
        return $this->hasMany(EmailTemplate::class, 'parent_id');
    }

    public function getMainParent()
    {
        $parent = $this->parentTemplate;

        while ($parent && $parent->parentTemplate) {
            $parent = $parent->parentTemplate;
        }

        return $parent;
    }

    public function parent()
    {
        return $this->belongsTo(EmailTemplate::class, 'parent_id');
    }

    public function getDisplayNameAttribute()
    {
        $prefix = '';
        $category = $this;
        while ($category->parent) {
            $prefix .= ' ─ ';
            $category = $category->parent;
        }
        return $prefix . ' ' . $this->name;
    }

    protected static function getRootCategoryIds($templateId)
    {
        $template = static::find($templateId);
        $rootTemplateId = $templateId;

        while ($template && $template->parent_id) { 
            $template = static::find($template->parent_id);
            $rootTemplateId = $template->id;
        }

        return $rootTemplateId;
    }

    protected static function getFullBranchIds($templateId)
    {
        $rootId = static::getRootCategoryIds($templateId);
        $categories = static::with('subcategories')->where('id', $rootId)->get();
        $disabledIds = [];

        foreach ($categories as $category) {
            $disabledIds = array_merge($disabledIds, static::getDescendantIds($category));
            $disabledIds[] = $category->id;
        }

        return $disabledIds;
    }

    protected static function getDescendantIds($category)
    {
        $descendantIds = [];
        $category->load('subcategories');

        foreach ($category->subcategories as $subcategory) {
            $descendantIds[] = $subcategory->id;
            $descendantIds = array_merge($descendantIds, static::getDescendantIds($subcategory));
        }

        return $descendantIds;
    }

    public static function boot()
    {
        parent::boot();

        static::updating(function ($model) {
            $model->depth = $model->parentTemplate ? $model->parentTemplate->depth + 1 : 0;
        });

        static::saved(function ($template) {
            static::recalculateSortIndexes();
            static::recalculateDepth();
        });

        static::deleted(function ($category) {
            static::recalculateSortIndexes();
        });
    }

    public function updateChildFullNames()
    {
        foreach ($this->subcategories as $subcategory) {
            $subcategory->updateFullName();
            $subcategory->save();
            $subcategory->updateChildFullNames();
        }
    }

    public static function recalculateDepth()
    {
        $emailTemplates = EmailTemplate::all();

        foreach ($emailTemplates as $template) {
            $depth = 0;

            $currentTemplate = $template;
            while ($currentTemplate->parentTemplate) {
                $depth++;
                $currentTemplate = $currentTemplate->parentTemplate;
            }

            if ($template->depth !== $depth) {
                $template->depth = $depth;
                $template->saveQuietly();
            }
        }
    }

    public static function recalculateSortIndexes()
    {
        $categories = self::with('subcategories')->whereNull('parent_id')->get();

        $index = 1;
        foreach ($categories as $category) {
            $index = self::setSortIndex($category, $index);
        }
    }

    private static function setSortIndex($category, $currentIndex)
    {
        $category->sort_index = $currentIndex;
        $category->saveQuietly();

        $nextIndex = $currentIndex + 1;

        foreach ($category->subcategories()->orderBy('name')->get() as $child) {
            $nextIndex = self::setSortIndex($child, $nextIndex);
        }

        return $nextIndex;
    }
}
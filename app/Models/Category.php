<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Nova\Actions\Actionable;

class Category extends Model
{
    use Actionable, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'description',
        'notes',
        'brand_id',
        'full_name',
        'thumbnail',
        'status',
        'display_order',
        'commission_amount',
        'commission_type'
    ];

    const STATUS_TYPE_ENABLED = 'enabled';
    const STATUS_TYPE_DISABLED = 'disabled';
    const STATUS_TYPE_DRAFT = 'draft';

    public static array $statusesMap = [
        'enabled' => 'Enabled',
        'disabled' => 'Disabled',
        'draft' => 'Draft',
    ];

    public static array $commissionTypes = [
        'fixed' => 'Fixed',
        'percentage' => 'Percentage'
    ];

    public function products()
    {
        $categoryIds = $this->getAllSubcategoryIds($this->id);
        $categoryIds[] = $this->id; // Include the current category ID
        return Product::whereHas('categories', function ($query) use ($categoryIds) {
            $query->whereIn('categories.id', $categoryIds);
        });
    }

    public function getAllSubcategoryIds($categoryId)
    {
        $subcategories = $this->where('parent_id', $categoryId)->get();
        $ids = [];

        foreach ($subcategories as $subcategory) {
            $ids[] = $subcategory->id;
            $ids = array_merge($ids, $this->getAllSubcategoryIds($subcategory->id));
        }

        return $ids;
    }

    public function getAllSubcategoriesWithChildren($categoryId)
    {
        $subcategories = $this->where('parent_id', $categoryId)->get();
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
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function getMainParent()
    {
        $parent = $this->parent;

        while ($parent && $parent->parent) {
            $parent = $parent->parent;
        }

        return $parent;
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function getFullNameAttribute()
    {
        if ($this->parent) {
            return $this->parent->full_name . ' > ' . $this->name;
        }

        return $this->name;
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

    protected static function getRootCategoryIds($categoryId)
    {
        $category = static::find($categoryId);
        $rootCategoryId = $categoryId;

        while ($category->parent_id) {
            $category = static::find($category->parent_id);
            $rootCategoryId = $category->id;
        }

        return $rootCategoryId;
    }

    protected static function getFullBranchIds($categoryId)
    {
        $rootId = static::getRootCategoryIds($categoryId);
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

    public static function categoryOptions($currentCategoryId = null, $prefix = '')
    {
        $brandId = session('selected_brand');
        $categories = static::where('brand_id', $brandId)
            ->with('subcategories')
            ->get()
            ->groupBy('parent_id');

        $disabledIds = false;
        if ($currentCategoryId) {
            $disabledIds = static::getFullBranchIds($currentCategoryId);
        }

        $buildOptions = function ($categories, $parentId = null, $prefix = '') use (&$buildOptions, $disabledIds) {
            $options = [];
            if (isset($categories[$parentId])) {
                foreach ($categories[$parentId] as $category) {

                    if ($disabledIds) {
                        $isDisabled = in_array($category->id, $disabledIds);
                    } else {
                        $isDisabled = false;
                    }

                    $options[] = [
                        'value' => $category->id,
                        'label' => $prefix . $category->name,
                        'disabled' => $isDisabled
                    ];
                    $options = array_merge($options, $buildOptions($categories, $category->id, $prefix . ' - '));
                }
            }
            return $options;
        };

        return $buildOptions($categories, null, $prefix);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (is_null($category->brand_id)) {
                $category->brand_id = session('selected_brand');
            }
        });

        static::updating(function ($model) {
            $model->depth = $model->parent ? $model->parent->depth + 1 : 0;
        });

        static::deleting(function ($category) {
            $category->subcategories()->get()->each(function ($child) {
                $child->delete();
            });

            if ($category->isForceDeleting()) {
                $category->products()->get()->each(function ($product) {
                    $product->forceDelete();
                });
            } else {
                $category->products()->get()->each(function ($product) {
                    $product->delete();
                });
            }
        });

        static::updated(function ($category) {
            if ($category->isDirty(['name', 'parent_id'])) {
                $category->updateFullName();
                $category->updateChildFullNames();
            }
        });

        static::saved(function ($category) {
            static::recalculateSortIndexes();
            static::recalculateDepth();
        });

        static::deleted(function ($category) {
            static::recalculateSortIndexes();
        });
    }

    public function updateFullName()
    {
        $this->full_name = $this->getFullNameAttribute();
    }

    public function updateChildFullNames()
    {
        foreach ($this->subcategories as $subcategory) {
            $subcategory->updateFullName();
            $subcategory->save();
            $subcategory->updateChildFullNames();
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

    public static function recalculateDepth()
    {
        $categories = Category::all();

        foreach ($categories as $category) {
            $depth = 0;

            $currentCategory = $category;

            while ($currentCategory->parent) {
                $depth++;
                $currentCategory = $currentCategory->parent;
            }

            if ($category->depth !== $depth) {
                $category->depth = $depth;
                $category->saveQuietly();
            }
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

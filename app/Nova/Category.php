<?php

namespace App\Nova;

use App\Models\Product as ProductModel;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\HasActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\FormData;
use Webdeva\RowField\RowField;
use Webdeva\Tabs\Tab;
use Webdeva\Tabs\Tabs;
use Webdeva\Tabs\Traits\HasActionsInTabs;
use Webdeva\Tabs\Traits\HasTabs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\HasManyThrough;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Slug;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use DemoSuite\ExpandCollapseField\ExpandCollapseField;
use App\Models\Category as CategoryModel;
use Illuminate\Validation\Rule;

class Category extends Resource
{
    use HasTabs;
    use HasActionsInTabs;
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;

    public static $model = \App\Models\Category::class;

    public static $title = 'full_name';

    public static $search = [
        'name'
    ];

    public static array $indexDefaultOrder = [
        'sort_index' => 'asc'
    ];

    public static $perPageOptions = [20000];

    public static $clickAction = 'ignore';


    public static function getIndexSubtitle()
    {
        return 'Edit, Create, Delete Categories.';
    }

    public static function getEditSubtitle()
    {
        return 'Edit, Delete, Assign or Modify Categories.';
    }


    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->hide(),
            Tabs::make(__(':resource Details: :title', ['resource' => $this->singularLabel(), 'title' => (string)$this->title()]), [
                new Tab('Basic Information', $this->basicInformationFields($request)),
                // new Tab('Parent Category', $this->parentCategoryFields($request)),
                // new Tab('Description', $this->descriptionFields($request)),
                new Tab('Settings', $this->settingsFields($request)),
                new Tab('Subcategories', $this->subcategoryFields($request)),
                new Tab('Products', $this->productFields($request)),
                Tab::make('Actions', [
                    $this->actionfield(),
                ]),
            ])->withToolbar(),
        ];
    }

    protected function basicInformationFields(NovaRequest $request)
    {
        return [
            Text::make('Name', 'name')
                ->help('Create a category or subcategory (limit three levels of subcategories)')
                ->fullWidth()
                ->rules('required', 'string', 'max:255')
                ->asHtml(),
            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            Text::make('Slug', 'slug')
                ->help('URL-friendly version of the category name')
                ->fullWidth()
                ->creationRules('required', 'string', 'max:255', 'alpha_dash:ascii', 'unique:categories,slug')
                ->updateRules('required', 'string', 'max:255', 'alpha_dash:ascii', 'unique:categories,slug,{{resourceId}}')->dependsOnCreating(['name'], function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('name')) {
                        $field->setValue(Str::slug($formData->value('name')));
                    }
                }),

            Avatar::make('Thumbnail', 'thumbnail')
                ->disk('public')
                ->path('categories/images')
                ->preview(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->thumbnail(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->rules('nullable', 'image', 'mimes:jpg,jpeg,png,svg,webp', 'max:2048', 'dimensions:max_width=800,max_height=400')
                ->acceptedTypes('.jpeg,.png,.jpg,.svg,.webp')
                ->withMeta(["addClass" => "width-800 height-400"]),

            Select::make('Parent Category', 'parent_id')
                ->options(function () use ($request) {
                    return Category::categoryOptions($request->resourceId);
                })
                ->displayUsingLabels()
                ->hideFromIndex()
                ->nullable()
                ->help('Select a parent category')
                ->fullWidth(),
            Textarea::make('Description'),
        ];
    }

    // protected function parentCategoryFields(NovaRequest $request)
    // {
    //     return [
    //         Select::make('Parent Category', 'parent_id')
    //             ->options(function () use ($request) {
    //                 return Category::categoryOptions($request->resourceId);
    //             })
    //             ->displayUsingLabels()
    //             ->hideFromIndex()
    //             ->nullable()
    //             ->help('Select a parent category')
    //             ->fullWidth(),
    //     ];
    // }

    // protected function descriptionFields(NovaRequest $request)
    // {
    //     return [
    //         Textarea::make('Description'),
    //     ];
    // }

    protected function settingsFields(NovaRequest $request)
    {
        return [
            Select::make('Status', 'status')
                ->options(CategoryModel::$statusesMap)
                ->displayUsingLabels()
                ->rules('required'),

            Number::make('Display Order', 'display_order')
                ->help('Order in which the category appears in listings')
                ->rules('required', 'integer', 'min:0')
                ->default(0),

            Textarea::make('Notes', 'notes')
                ->rules('nullable', 'string'),

            Select::make('Commission Type', 'commission_type')
                ->options(CategoryModel::$commissionTypes)
                ->displayUsingLabels(),

            Number::make('Commission Amount', 'commission_amount')->sortable()
                ->step(0.01)
                ->min(0)
                ->default(function () {
                    return 0;
                })
                ->dependsOn(['commission_type'], function (Number $field, NovaRequest $request, FormData $formData) {
                    if ($formData->value('commission_type')) {
                        $field->show();
                    } else {
                        $field->hide();
                    }
                }),
             
        ];
    }

    protected function subcategoryFields(NovaRequest $request)
    {
        return [
            HasManyThrough::make('Subcategories', 'subcategories', Category::class)
        ];
    }

    protected function productFields(NovaRequest $request)
    {
        return [
            HasMany::make('Products', 'products', Product::class)
        ];
    }

    public static function authorizedToViewAny(Request $request)
    {
        return session()->has('selected_brand');
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        if ($brandId = session('selected_brand')) {
            $query->where('brand_id', $brandId);
        }

        if (empty($request->get('orderBy'))) {
            $query->getQuery()->orders = [];
            return $query->orderBy(key(static::$indexDefaultOrder), reset(static::$indexDefaultOrder));
        }

        return $query;
    }

    public function fieldsForIndex(NovaRequest $request): array
    {
        return [
            Text::make('Category Name', 'name')
                ->displayUsing(function () {
                    $categoryName = $this->name;
                    $editUrl = "/resources/categories/{$this->id}/edit";
                    $svgIcon = $this->depth == 0 ? "<svg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='1.5' stroke='currentColor' class='w-5 h-5'>
                        <path stroke-linecap='round' stroke-linejoin='round' d='M16.862 4.487l1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10' />
                    </svg>" : '';
                    $editButton = "<a class='flex gap-1 items-center' href='#' onclick='event.preventDefault(); Nova.visit(\"{$editUrl}\", { openInModal: true })'>
                        <span class='text-[#596066]' style='text-decoration: underline;'>{$categoryName}</span>
                            {$svgIcon}
                        </a>";
                    return "{$editButton}";
                })
                ->asHtml(),

            Avatar::make('Image', 'thumbnail')
                ->disk('public')
                ->path('categories/images')
                ->preview(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->thumbnail(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->rules('nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'),

            Text::make('Product')
                ->displayUsing(function () {
                    $products = $this->products()->count();
                    return $products . ' Product';
                }),

            Text::make('Parent id', 'parent_id'),

            Text::make('Depth', 'depth'),

            Boolean::make('subcategories', function () {
                return $this->subcategories()->exists();
            }),

            Text::make('main_parent_id', function () {
                $mainParent = $this->getMainParent();
                return $mainParent ? $mainParent->id : null;
            }),

            Select::make('Status', 'status')
                ->displayUsing(function () {
                    return CategoryModel::$statusesMap[$this->status] ?? 'Unknown';
                })
                ->withMeta(['addClass' => 'status-' . ($this->status)])
        ];
    }

    public function authorizedToDelete(Request $request)
    {
        return true;
    }

    public function authorizedToReplicate(Request $request)
    {
        return true;
    }
}

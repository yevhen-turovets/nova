<?php

namespace App\Nova;

use App\Helpers\CurrencyFormatter;
use App\Models\Product as ProductModel;
use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\DateTime;
use Webdeva\RowField\RowField;
use Webdeva\Tabs\Tab;
use Webdeva\Tabs\Tabs;
use Webdeva\Tabs\Traits\HasActionsInTabs;
use Webdeva\Tabs\Traits\HasTabs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Currency;
use Laravel\Nova\Fields\FormData;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Line;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Stack;
use Laravel\Nova\Fields\Tag;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Panel;
use Laravel\Nova\Resource;
use Ebess\AdvancedNovaMediaLibrary\Fields\Files;
use Ebess\AdvancedNovaMediaLibrary\Fields\Media;
use Ebess\AdvancedNovaMediaLibrary\Fields\Images;
use Laravel\Nova\Actions\ActionResource;
use Marshmallow\NovaResourceClick\Traits\HasClickAction;
use Webdeva\CustomNovaTabs\CustomNovaTabs;

class Product extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasTabs;
    use HasActionsInTabs;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\Product::class;

    public static $title = 'name';
    public static $perPageOptions = [10, 25, 50, 100];


    public static $search = [
        'name', 'sku'
    ];

    public static $clickAction = 'edit';

    // public function fields(NovaRequest $request)
    // {
    //     $tabs = new CustomNovaTabs();

    //     return [
    //         ID::make()->hide(),

    //         // Creating tabs using the custom CustomNovaTabs class
    //         $tabs->createTab(__('Basic Information'), $this->basicInformationFields()),
    //         $tabs->createTab(__('Categories'), $this->categoryFields()),
    //         $tabs->createTab(__('Descriptions'), $this->descriptionFields()),
    //         $tabs->createTab(__('Pricing & Stock'), $this->pricingAndStockFields()),
    //         $tabs->createTab(__('Tax Information'), $this->taxInformationFields()),

    //         // Creating a tab for actions
    //         $tabs->createTab(__('Actions'), [
    //             $this->actionField(),
    //         ]),
    //     ];
    // }

    public static function authorizedToViewAny(Request $request)
    {
        return session()->has('selected_brand');
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        if ($brandId = session('selected_brand')) {
            return $query->where('brand_id', $brandId);
        }

        return $query;
    }

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->hide(),
            Tabs::make(__(':resource Details: :title', ['resource' => $this->singularLabel(), 'title' => (string)$this->title()]), [
                new Tab('Basic Information', $this->basicInformationFields()),
                new Tab('Categories', $this->categoryFields()),
                new Tab('Descriptions', $this->descriptionFields()),
                new Tab('Pricing & Stock', $this->pricingAndStockFields()),
                new Tab('Tax Information', $this->taxInformationFields()),
                new Tab('Customisation Forms', $this->formFields()),
                Tab::make('Actions', [
                    $this->actionfield(),
                ]),
            ])->withToolbar(),
        ];
    }

    protected function basicInformationFields()
    {
        return [
            Text::make('Name', 'name')
                ->sortable()
                ->rules('required', 'string', 'max:255'),

            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),

            Text::make('SKU', 'sku')
                ->sortable()
                ->rules('required', 'string', 'max:255', 'unique:products,sku,{{resourceId}}', 'regex:/^[A-Z0-9-]+$/')
                ->help('Enter a unique SKU for the product. The SKU can contain only uppercase letters (A-Z), numbers (0-9), and hyphens (-). Maximum length is 255 characters.'),

            Avatar::make('Product Image', 'icon')
                ->disk('public')
                ->path('products')
                ->preview(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->thumbnail(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->rules('nullable', 'image', 'mimes:jpg,jpeg,png,svg', 'max:2048', 'dimensions:max_width=800,max_height=400')
                ->acceptedTypes('.jpg,.jpeg,.png,.svg')
                ->withMeta(["addClass" => "width-800 height-400"]),

            Text::make('Product Link', 'link')
                ->hideFromIndex()
                ->sortable()
                ->rules('nullable', 'string'),
        ];
    }

    protected function categoryFields()
    {
        return [
            Tag::make('Categories', 'categories', Category::class)
                ->sortable()
                ->withPreview()
                ->rules('required'),
        ];
    }

    protected function descriptionFields()
    {
        return [
            Textarea::make('Product Short Description', 'short_description')
                ->sortable()
                ->hideFromIndex()
                ->alwaysShow(),

            Trix::make('Product Long Description', 'long_description')
                ->hideFromIndex()
                ->sortable()
                ->alwaysShow(),
        ];
    }

    protected function pricingAndStockFields()
    {
        return [
            Number::make('Price', 'price')
                ->min(0)
                ->step(0.01)
                ->sortable()
                ->rules('required', 'numeric'),

            Select::make('Stock Status', 'stock_status')
                ->options([
                    'in_stock' => 'In Stock',
                    'out_of_stock' => 'Out of Stock',
                    'disabled' => 'Disabled',
                    'draft' => 'Draft'
                ])
                ->displayUsingLabels()
                ->sortable()
                ->rules('required', 'in:in_stock,out_of_stock,disabled,draft')
                ->displayUsing(function ($value) {
                    switch ($value) {
                        case 'in_stock':
                            return '🟢 In Stock';
                        case 'out_of_stock':
                            return '🔴 Out of Stock';
                        case 'disabled':
                            return '🟡 Disabled';
                        case 'draft':
                            return '🔴 Draft';
                        default:
                            return '⚪ Unknown';
                    }
                }),

            Boolean::make('Limit Purchases to 1 Item per Order', 'limit_per_order')
                ->hideFromIndex()
                ->trueValue('1')
                ->falseValue('0')
                ->sortable()
                ->default(false),

            Select::make('Commission Type', 'commission_type')
                ->options(ProductModel::$commissionTypes)
                ->displayUsingLabels(),

            Number::make('Commission Amount', 'commission_amount')->sortable()
                ->step(0.01)
                ->min(0)
                ->default(function () {
                    return 0;
                })
                ->dependsOn(['price', 'commission_type'], function (Number $field, NovaRequest $request, FormData $formData) {
                    $commissionType = $formData->value('commission_type');
                    if ($commissionType) {
                        $price = $commissionType === 'fixed' ? ($formData->value('price') ?? 0) : 100;
                        $field->max($price);
                        $field->show();
                    } else {
                        $field->hide();
                    }
                }),
        ];
    }

    protected function taxInformationFields()
    {
        return [
            Boolean::make('Is Product Taxable?', 'is_taxable')
                ->hideFromIndex()
                ->trueValue('1')
                ->falseValue('0')
                ->sortable()
                ->fillUsing(function ($request, $model, $attribute, $requestAttribute) {
                    $model->{$attribute} = $request->input($requestAttribute) === '1';
                })
                ->default(false),

            Select::make('Tax Class', 'tax_class_id')
                ->hideFromIndex()
                ->hideFromDetail(function (NovaRequest $request, $resource) {
                    return $resource->is_taxable !== true;
                })
                ->options(\App\Models\TaxClass::pluck('name', 'id'))
                ->searchable()
                ->nullable()
                ->displayUsingLabels()
                ->rules('nullable')
                ->dependsOn(['is_taxable'], function (Select $field, NovaRequest $request, FormData $formData) {
                    if ($formData->boolean('is_taxable') === true) {
                        $field->show();
                    } else {
                        $field->hide();
                    }
                }),
        ];
    }

    protected function formFields()
    {
        return [
            Select::make('Customisation Form', 'customisation_form_id')
                ->options(\App\Models\CustomisationForm::where('form_category', 'variation')->where('form_status', 'enabled')->where('brand_id', session('selected_brand'))->pluck('title', 'id'))
                ->nullable()
                ->displayUsingLabels()
                ->rules('nullable'),

            Select::make('Login Form', 'login_form_id')
                ->options(\App\Models\CustomisationForm::where('form_category', 'login_details')->where('form_status', 'enabled')->where('brand_id', session('selected_brand'))->pluck('title', 'id'))
                ->nullable()
                ->displayUsingLabels()
                ->rules('nullable'),
        ];
    }

    public function fieldsForIndex(NovaRequest $request)
    {
        return [
            Avatar::make('Product Image', 'icon')->withMeta(["addClass" => "product-icon-index"]),
//            Images::make('Image', 'icon'),
            Text::make('Name', 'name')->displayUsing(function () {
                $editUrl = "/resources/products/{$this->id}/edit";
                $editButton = "<a class='flex gap-1 items-center' href='#' onclick='event.preventDefault(); Nova.visit(\"{$editUrl}\", { openInModal: true })'>
                <span class='underlined-text dark:text-white !important' style='text-decoration: underline;'>{$this->name}</span>
                </a>";
                return "{$editButton}";
            })
                ->asHtml()
                ->sortable(),

            Text::make('SKU', 'sku')
                ->rules('required', 'string', 'max:255', 'unique:products,sku,{{resourceId}}', 'regex:/^[A-Z0-9-]+$/')
                ->sortable()
                ->help('Enter a unique SKU for the product. The SKU can contain only uppercase letters (A-Z), numbers (0-9), and hyphens (-). Maximum length is 255 characters.'),

            Number::make('Price', 'price')
                ->min(0)
                ->step(0.01)
                ->sortable()
                ->rules('required', 'numeric')
                ->displayUsing(fn($value) => CurrencyFormatter::formatPrice($value, config('app.instance_currency'))),

            Stack::make(
                'Categories',
                [
                    Line::make('Category', function () {
                        $category = optional($this->categories->first())->full_name;
                        $categoryId = optional($this->categories->first())->id;
                        if ($category) {
                            $parts = explode(' > ', $category);
                            $first = $parts[0];
                            $last = end($parts);
                            $fullName = '';
                            foreach ($parts as $part) {
                                if ($part === $last) {
                                    $fullName .= $part;
                                } else {
                                    $fullName .= $part . ', ';
                                }
                            }
                            $shortName = strlen($fullName) > 18 ? substr($fullName, 0, 18) . '...' : $fullName;
                            $editUrl = "/resources/categories/{$categoryId}/edit";
                            $editButton = "<a class='flex gap-1 items-center' href='#' onclick='event.preventDefault(); Nova.visit(\"{$editUrl}\", { openInModal: true })'>
                            <span class='underlined-text dark:text-white !important' style='text-decoration: underline;' title='{$fullName}'>{$shortName}</span>
                            </a>";
                            return "{$editButton}";
                        }
                        return null;
                    })->asHtml()->asHeading()
                ]
            )->sortable(),

            Stack::make('Status', [
                Line::make('Stock Status', function () {
                    switch ($this->stock_status) {
                        case 'in_stock':
                            return '<div class="in_stock"><span class="whitespace-nowrap">In Stock</span>';
                        case 'out_of_stock':
                            return '<div class="out_of_stock"><span class="whitespace-nowrap">Out of Stock</span></div>';
                        case 'disabled':
                            return '<div class="out_of_stock"><span class="whitespace-nowrap">Disabled</span></div>';
                        case 'draft':
                            return '<div class="draft"><span class="whitespace-nowrap">Draft</span></div>';
                        default:
                            return '<div class="status-disabled"><span class="whitespace-nowrap"></span></div>';
                    }
                })->asHtml(),
            ])
                ->sortable()
                ->rules('required'),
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

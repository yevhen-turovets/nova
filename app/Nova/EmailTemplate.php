<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Tag;
use Laravel\Nova\Fields\File;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Webdeva\RowField\RowField;
use Webdeva\Tabs\Tabs;
use Webdeva\Switch\SwitchComponent;

// Added missing import for Tabs
use Webdeva\Tabs\Tab;
use App\Models\EmailTemplate as EmailTemplateModel;
use App\Models\OrderStatus;
use App\Nova\Traits\HasActionTrait;
use Illuminate\Http\Request;
use Webdeva\EmailContentPreview\EmailContentPreview;

class EmailTemplate extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;

    public static $model = EmailTemplateModel::class;

    public static $title = 'name';

    public static $search = [
        'id',
        'name'
    ];


    public static array $indexDefaultOrder = [
        'sort_index' => 'asc'
    ];

    public function fields(NovaRequest $request)
    {
        return [
            Tabs::make('Email Template Details', [
                new Tab('General', [
                    (new RowField('Template Name', [
                        Text::make('Name', 'name')->sortable()->rules('required', 'max:255'),
                        SwitchComponent::make('Active', 'active')
                            ->indexToggle(false)
                            ->detailToggle(false),
                    ]))->withoutLabels()->requiredField(),
                    DateTime::make('Created', 'created_at')
                        ->sortable()
                        ->displayUsing(function ($value) {
                            return Carbon::parse($value)->format('M j, g:i A');
                        })->readonly(),
                    Select::make('Parent Template', 'parent_id')->options($this->getParentTemplateOptions())->searchable()->nullable(),
                    Select::make('Email From', 'smtp_account_id')->options(\App\Models\SmtpAccount::pluck('host', 'id'))->rules('required')->searchable(),
                    Text::make('Email Subject')->rules('required', 'max:255'),
                    Text::make('Email BCC'),
                    File::make('Email Attachments')
                        ->rules('nullable', 'image', 'mimes:jpg,jpeg,png,svg', 'max:2048', 'dimensions:max_width=800,max_height=400')
                        ->acceptedTypes('.jpg,.jpeg,.png,.svg')
                        ->withMeta(["addClass" => "width-800 height-400"]),
                ]),

                ID::make()->sortable(),

                new Tab('Conditions', [
                    Select::make('Assign Order Status', 'assign_order_status_id')
                        ->options(OrderStatus::pluck('display_name', 'id')->toArray()) // Fetches display names
                        ->displayUsingLabels()
                        ->sortable()
                        ->rules('nullable'),
                    Tag::make('Restrict by Categories', 'categories', Category::class)->searchable(),
                    Tag::make('Restrict by Products', 'products', Product::class)->searchable(),
                    Select::make('Custom Condition', 'custom_restriction')
                        ->options([
                            'new_customer' => 'New Customer',
                            'reset_password' => 'Reset Password',
                            'seller_invitation' => 'Seller Invitation',
                        ])
                        ->displayUsingLabels()
                        ->searchable()
                        ->nullable(),
                ]),

                new Tab('Content', [
                    EmailContentPreview::make('')
                        ->withMeta([
                            'id' => $this->id,
                            'assign_order_status_id' => $this->assign_order_status_id ?? '',
                            'email_from' => $this->smtp_account_id ?? '',
                            'email_subject' => $this->email_subject ?? '',
                            'html_main_section' => $this->html_main_section ?? '',
                            'html_heading' => $this->html_heading ?? '',
                            'html_bottom_section' => $this->html_bottom_section ?? '',
                        ])
                ]),
            ])
        ];
    }


    public function fieldsForIndex(NovaRequest $request): array
    {
        return [
            Text::make('Template Name', 'name')
                ->displayUsing(function () {
                    $emailTemplateName = $this->name;
                    $editUrl = "/resources/email-templates/{$this->id}/edit";
                    $svgIcon = $this->depth == 0 ? "<svg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='1.5' stroke='currentColor' class='w-5 h-5'>
                        <path stroke-linecap='round' stroke-linejoin='round' d='M16.862 4.487l1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10' />
                    </svg>" : '';
                    $editButton = "<a class='flex gap-1 items-center' href='#' onclick='event.preventDefault(); Nova.visit(\"{$editUrl}\", { openInModal: true })'>
                        <span class='text-[#596066]' style='text-decoration: underline;'>{$emailTemplateName}</span>
                            {$svgIcon}
                        </a>";
                    return "{$editButton}";
                })
                ->asHtml(),

            ID::make()->sortable(),

            Text::make('Parent', 'parent_id'),

            Text::make('Parent', 'parent_id'),

            Text::make('Depth', 'depth'),

            Boolean::make('subcategories', function () {
                return $this->subcategories()->exists();
            }),

            Text::make('main_parent_id', function () {
                $mainParent = $this->getMainParent();
                return $mainParent ? $mainParent->id : null;
            }),

            Select::make('Status', 'is_enabled')
                ->displayUsing(function () {
                    return $this->active ? 'Enabled' : 'Disabled';
                })
                ->withMeta(['addClass' => 'status-' . ($this->active ? 'enabled' : 'disabled')]),
        ];
    }

    protected function getExcludedTemplateIds($templateId)
    {
        if (!$templateId) {
            return [];
        }

        $excludedIds = [$templateId];
        $children = EmailTemplate::where('parent_id', $templateId)->get();

        foreach ($children as $child) {
            $excludedIds = array_merge($excludedIds, $this->getExcludedTemplateIds($child->id));
        }

        return $excludedIds;
    }

    protected function getParentTemplateOptions()
    {
        $templateId = $this->resource->id ?? null;
        $excludedIds = $this->getExcludedTemplateIds($templateId);

        return EmailTemplate::whereNotIn('id', $excludedIds)->pluck('name', 'id');
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        if (empty($request->get('orderBy'))) {
            $query->getQuery()->orders = [];
            return $query->orderBy(key(static::$indexDefaultOrder), reset(static::$indexDefaultOrder));
        }

        return $query;
    }


    public function authorizedToDelete(Request $request)
    {
        $criticalTemplates = EmailTemplate::whereIn('email_subject', [
            'Invitation To Join A Team',
            'Inviting A New Admin'
        ])->pluck('id')->toArray();

        return !in_array($this->id, $criticalTemplates);
    }
}

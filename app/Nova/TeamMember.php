<?php

namespace App\Nova;

use Laravel\Nova\Resource;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Illuminate\Support\Facades\Storage;
use Vendor\CustomButtons\CustomButtons;
use Webdeva\CustomTitle\CustomTitle;
use Vendor\InviteMember\InviteMember;
use App\Models\Country as CountryModel;
use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\HideActionButtonsTrait;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\FormData;
use Webdeva\CustomSelect\CustomSelect;
use Webdeva\RowField\RowField;
use App\Nova\Traits\RedirectAfterActionTrait;

class TeamMember extends Resource
{
    use RedirectAfterActionTrait;
    use HideActionButtonsTrait;
    use HasActionTrait;

    public static $model = \App\Models\Seller::class;

    public static $title = 'name';

    public static $search = [
        'id',
        'first_name',
        'last_name',
        'email',
    ];

    public static $clickAction = 'edit';

    public function fields(NovaRequest $request)
    {
        $countries = CountryModel::all()->toArray();
        $countriesMap = array_map(function ($country) {
            $countryName = $country['name'];
            $countryCode = strtolower($country['code']);
            $iconUrl = "https://flagcdn.com/w40/$countryCode.jpg";
            $imageTag = "<img src='$iconUrl' class='rounded-full' alt='Icon' style='width: 20px; height: 20px; margin-right: 8px;'>";

            $countryField = "<div class='flex items-center'>
                            {$imageTag}
                            <span class='select-option-label truncate'>{$countryName}</span>
                        </div>";

            $country['label'] = $countryName;
            $country['html'] = $countryField;
            $country['value'] = $country['id'];

            return $country;
        }, $countries);


        return [
            ID::make()->sortable(),

            (new RowField('Name', [
                Text::make('First Name')
                    ->rules('required', 'max:255'),
                Text::make('Last Name')
                    ->rules('required', 'max:255'),
            ]))->requiredField(),

            CustomSelect::make('Country', 'country_id')
                ->sortable()
                ->rules('required')
                ->data($countriesMap)
                ->asHtml(true),

            Text::make('Store Name')
                ->nullable(),

            Text::make('Email Address', 'email')
                ->rules('required', 'email', 'max:255'),

            Avatar::make('Profile Picture')
                ->disk('public')
                ->path('profile-pictures')
                ->preview(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->thumbnail(function ($value) {
                    return $value ? Storage::url($value) : null;
                })
                ->rules('nullable', 'image', 'mimes:png,jpg', 'max:2048', 'dimensions:max_width=800,max_height=400')
                ->acceptedTypes('.png,.jpg')
                ->withMeta(["addClass" => "width-800 height-400"]),

            Text::make('Discord Username')
                ->rules('required', 'max:255')
                ->withMeta(["addClass" => "discord-field label-icon"]),

            Text::make('Telegram Username')
                ->withMeta(["addClass" => "telegram-field label-icon"])
                ->nullable(),

            Boolean::make('Owns Team', 'owns_team')
                ->trueValue('1')
                ->falseValue('0')
                ->sortable()
                ->default(false)
                ->hideWhenCreating()
                ->hideWhenUpdating(),

            Text::make('Team Name', 'team_name')
                ->nullable()
                ->rules('required_if:owns_team,true', 'max:255')
                ->dependsOn('owns_team', function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->boolean('owns_team')) {
                        $field->show();
                    } else {
                        $field->hide();
                    }
                })->hideWhenCreating(),

            BelongsTo::make('Works For Supplier', 'supplier', self::class)
                ->nullable()
                ->rules(function () {
                    return $this->owns_team ? 'prohibited' : '';
                })
                ->dependsOn('owns_team', function (BelongsTo $field, NovaRequest $request, FormData $formData) {
                    if (!$formData->boolean('owns_team')) {
                        $field->show();
                    } else {
                        $field->hide();
                    }
                })->hideWhenCreating()
                ->hideWhenUpdating(),
            Text::make('', function () {
                return '<a href="/api/seller/unlink-user/' . $this->id . '" class="independent-account text-left appearance-none cursor-pointer rounded text-sm font-bold relative disabled:cursor-not-allowed inline-flex items-center justify-center bg-transparent border-transparent h-9 w-9 independent-tooltip">
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                            <path d="M10.375 2.25a4.125 4.125 0 1 0 0 8.25 4.125 4.125 0 0 0 0-8.25ZM10.375 12a7.125 7.125 0 0 0-7.124 7.247.75.75 0 0 0 .363.63 13.067 13.067 0 0 0 6.761 1.873c2.472 0 4.786-.684 6.76-1.873a.75.75 0 0 0 .364-.63l.001-.12v-.002A7.125 7.125 0 0 0 10.375 12ZM16 9.75a.75.75 0 0 0 0 1.5h6a.75.75 0 0 0 0-1.5h-6Z" />
                        </svg>
                    </span>
                    </a>';
            })->asHtml(),
        ];
    }

    public function cards(NovaRequest $request)
    {
        return [
            (new CustomTitle())->data([
                'title' => 'Team',
                'subtitle' => '',
            ])->onlyOnIndex(),
            (new CustomTitle())->data([
                'title' => 'Team Member',
                'subtitle' => '',
                'showBackButton' => true
            ])->onlyOnForms()->showOnCreating(true),
            (new CustomButtons()),
            (new InviteMember())->onlyOnIndex()
        ];
    }

    public static function indexQuery(Request $request, $query)
    {
        if ($request->user()->isSeller()) {
            $sellerId = $request->user()->seller->id;

            return $query->where('works_for_supplier_id', $sellerId)->whereNull('deleted_at');
        }

        return $query->whereNull('deleted_at');
    }

    public static function authorizedToCreate(Request $request)
    {
        return true;
    }

    public function authorizedToDelete(Request $request)
    {
        return true;
    }

    public function authorizedToUpdate(Request $request)
    {
        return $request->user()->hasRole('seller');
    }
}

<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Laravel\Nova\Fields\Avatar;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Country;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\BelongsTo;
use Illuminate\Http\Request;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Laravel\Nova\Fields\FormData;
use Webdeva\CustomSelect\CustomSelect;
use Webdeva\RowField\RowField;
use Webdeva\Switch\SwitchComponent;
use Webdeva\Xcard\Xcard;
use App\Nova\Traits\HasActionTrait;
use App\Models\Country as CountryModel;
use App\Nova\Traits\RedirectAfterActionTrait;
use Vendor\CustomButtons\CustomButtons;

class Seller extends Resource
{
    use HasTitleCard {
        cards as protected defaultTitleCard;
    }
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\Seller::class;

    public static $title = 'store_name';

    public static $search = [
        'first_name',
        'last_name',
        'store_name',
        'email'
    ];

    public static function showBackButton(): string
    {
        return false;
    }

    public static function getIndexSubtitle(): string
    {
        return "Edit or Modify important information regarding your account.";
    }

    public static function getEditTitle(): string
    {
        return 'Seller Information';
    }

    public static function singularLabel()
    {
        return 'Seller Information';
    }

    public function hasResults(Request $request)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->exists();
        }

        return $this->where('user_id', $request->user()->id)->exists();
    }

    public function fields(Request $request)
    {
        $countries = CountryModel::active()->get()->toArray();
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
            ]))->requiredField()->onlyOnForms(),

            Text::make('Full Name')->displayUsing(function ($value) {
                return "$this->first_name $this->last_name";
            })->exceptOnForms(),

            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            CustomSelect::make('Country', 'country_id')
                ->sortable()
                ->rules('required')
                ->data($countriesMap)
                ->asHtml(true),

            Text::make('Store Name')
                ->nullable(),

            Text::make('Email Address', 'email')
                ->rules('required', 'email', 'max:255'),

//            Image::make('Profile Picture')
//                ->disk('public')
//                ->path('profile-pictures')
//                ->creationRules('nullable', 'mimes:png,jpg', 'max:2048', 'dimensions:max_width=800,max_height=400')
//                ->acceptedTypes('.png,.jpg')
//                ->withMeta(["addClass" => "width-800 height-400"]),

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
                ->default(false),

            Text::make('Team Name', 'team_name')
                ->nullable()
                ->rules('required_if:owns_team,true', 'max:255')
                ->dependsOn('owns_team', function (Text $field, NovaRequest $request, FormData $formData) {
                    if ($formData->boolean('owns_team')) {
                        $field->show();
                    } else {
                        $field->hide();
                    }
                }),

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
               })
        ];
    }

    public function cards(NovaRequest $request)
    {
        $defaultTitleCard = $this->defaultTitleCard($request);
        $customButtons = new CustomButtons();

        if (!$this->hasResults($request)) {
            $noDataCard = [
                (new
                Xcard("full"))->config(
                    [
                        "component" => "NoDataCard",
                        'cardType' => "plain",
                        'data' => []
                    ]
                ),
            ];

            return array_merge($defaultTitleCard, $noDataCard, [$customButtons]);
        }
        return array_merge($defaultTitleCard, [$customButtons]);
    }

    // Override the authorizedToView method to check for the current user
    public function authorizedToView(Request $request)
    {
        return $this->user_id === $request->user()->id;
    }

    // Override the authorizedToUpdate method to check for the current user
    public function authorizedToUpdate(Request $request)
    {
        return $this->user_id === $request->user()->id;
    }

    // Restrict index query to show only the seller record for the current user
    public static function indexQuery(NovaRequest $request, $query)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where('user_id', $request->user()->id);
    }


    // Only allow creation if the user doesn't already have a seller profile
    public static function authorizedToCreate(Request $request)
    {
        return !\App\Models\Seller::where('user_id', $request->user()->id)->exists();
    }

    public static function createButtonLabel()
    {
        return 'Invite Seller';
    }

    public function authorizedToDelete(Request $request)
    {
        return true;
    }
}

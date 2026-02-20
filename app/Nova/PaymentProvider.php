<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\HasActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class PaymentProvider extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;

    public static $model = \App\Models\PaymentProvider::class;

    public static $title = 'name';

    public static $search = [
        'id',
        'name'
    ];


    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Name')->sortable()->rules('required', 'max:255'),
            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            Boolean::make('Hooks On', 'hooks_on')->sortable()
                ->help('Hooks cannot be turned on without a valid Callback URL.'),
            Text::make('Callback URL', 'callback_url')
                ->sortable()
                ->rules('nullable', 'url', 'max:255')
                ->help('Provide a valid URL for the callback. Required if hooks are enabled.'),
        ];
    }

    public static function authorizedToCreate(Request $request)
    {
        return false;
    }

}

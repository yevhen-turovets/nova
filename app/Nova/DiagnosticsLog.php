<?php

namespace App\Nova;

use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;

class DiagnosticsLog extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\DiagnosticsLog::class;

    public static $title = 'short_message';

    public static $search = [
        'id', 'author_service', 'short_message'
    ];

    public static $clickAction = 'view';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            DateTime::make('Created On', 'created_on')->sortable()->readonly(),
            Select::make('Level')->options([
                'fatal' => 'Fatal',
                'error' => 'Error',
                'vip' => 'VIP',
                'info' => 'Info',
                'verbose' => 'Verbose',
            ])->sortable(),
            Text::make('Author Service', 'author_service')->sortable(),
            Text::make('Short Message', 'short_message')->sortable(),
            Textarea::make('Full Message', 'full_message')->alwaysShow(),
        ];
    }

    public function filters(NovaRequest $request)
    {
        return [
            new \App\Nova\Filters\DiagnosticsLogLevel,
            new \App\Nova\Filters\DiagnosticsLogAuthorService,
        ];
    }

    public static function indexQuery(NovaRequest $request, $query)
    {
        return $query->orderBy('created_on', 'desc');
    }

}

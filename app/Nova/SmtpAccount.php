<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\HasActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use App\Models\SmtpAccount as SmtpAccountModel;
use Illuminate\Http\Request;
use Laravel\Nova\Nova;
use Illuminate\Validation\Rules;
use App\Nova\Traits\RedirectAfterActionTrait;

class SmtpAccount extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = SmtpAccountModel::class;

    public static $title = 'host';

    public static $search = [
        'id', 'host'
    ];

    public static $clickAction = 'edit';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('Host')->sortable()->rules('required', 'max:255'),
            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            Text::make('Port')->sortable()->rules('required', 'max:5'),
            Text::make('Username')->sortable()->rules('required', 'max:255'),
            Password::make('Password')
                ->onlyOnForms()
                ->creationRules('required', Rules\Password::defaults())
                ->updateRules('nullable', Rules\Password::defaults()),
            Select::make('Encryption')->options(SmtpAccountModel::getEncryptionOptions())->sortable()->rules('nullable'),
            Text::make('Sender Name')->sortable()->rules('required', 'max:255'),
            Text::make('Email Address')->sortable()->rules('required', 'email', 'max:255'),
        ];
    }
}

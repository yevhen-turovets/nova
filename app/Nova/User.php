<?php

namespace App\Nova;

use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Gravatar;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\MorphToMany;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password as RulesPassword;
use Laravel\Nova\Fields\Boolean;
use Webdeva\CustomTitle\CustomTitle;

class User extends Resource
{
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\User::class;

    public static $title = 'name';

    public static $search = [
        'id', 'name', 'email',
    ];

    public static $clickAction = 'edit';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Gravatar::make()->maxWidth(50),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:255'),

            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly()->hide(),

            Text::make('Email')
                ->sortable()
                ->rules('required', 'email', 'max:254')
                ->creationRules('unique:users,email')
                ->updateRules('unique:users,email,{{resourceId}}'),

           Password::make('Password')
               ->onlyOnForms()
               ->creationRules('required', RulesPassword::defaults())
               ->updateRules('nullable', RulesPassword::defaults()),

            MorphToMany::make('Roles', 'roles', \Sereny\NovaPermissions\Nova\Role::class),
            MorphToMany::make('Permissions', 'permissions', \Sereny\NovaPermissions\Nova\Permission::class),
        ];
    }

    public function cards(NovaRequest $request)
    {
        return [
            (new CustomTitle())->data([
                'title' => 'Admin Settings',
                'subtitle' => '',
                'showBackButton' => false
            ])->showOnCreating(),
        ];
    }

    public static function redirectAfterUpdate(NovaRequest $request, $resource)
    {
        return '/dashboards/main';
    }
}

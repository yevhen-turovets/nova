<?php

namespace App\Nova;

use App\Nova\Traits\HasTitleCard;
use App\Nova\Traits\HideActionButtonsTrait;
use App\Nova\Traits\HasActionTrait;
use App\Nova\Traits\RedirectAfterActionTrait;
use Carbon\Carbon;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderStatus extends Resource
{
    use HasTitleCard;
    use HideActionButtonsTrait;
    use HasActionTrait;
    use RedirectAfterActionTrait;

    public static $model = \App\Models\OrderStatus::class;

    public static $title = 'display_name';

    public static $search = [
        'id', 'system_name', 'display_name'
    ];

    public static $clickAction = 'edit';

    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),
            Text::make('System Name')
                ->sortable()
                ->rules('required', 'max:255', 'unique:order_statuses,system_name,{{resourceId}}'),
            DateTime::make('Created', 'created_at')
                ->sortable()
                ->displayUsing(function ($value) {
                    return Carbon::parse($value)->format('M j, g:i A');
                })->readonly(),
            Textarea::make('Description')
                ->rules('nullable', 'string'),
            Text::make('Display Name')
                ->rules('required', 'max:255'),
            Select::make('Super Status', 'superstatus')
                ->options(\App\Models\OrderStatus::getSuperstatusOptions())
                ->displayUsingLabels()
                ->withMeta(['addClass' => 'status-' . $this->superstatus])
                ->rules('required')
        ];
    }

    public function authorizedToDelete(Request $request)
    {
        $adminId = Auth::id();
        $adminStatuses = OrderStatus::where('admin_id', $adminId)->pluck('id')->toArray();

        return in_array($this->id, $adminStatuses);
    }
}

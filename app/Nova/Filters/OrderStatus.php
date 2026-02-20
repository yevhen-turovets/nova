<?php

namespace App\Nova\Filters;

use Laravel\Nova\Filters\BooleanFilter;
use Laravel\Nova\Http\Requests\NovaRequest;

class OrderStatus extends BooleanFilter
{
    /**
     * Apply the filter to the given query.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param mixed $value
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function apply(NovaRequest $request, $query, $value)
    {

        $activeStatuses = array_keys(array_filter($value));
        if (count($activeStatuses) > 0) {
            return $query->whereIn('status_id', $activeStatuses);
        }
 
        return $query;
    }

    /**
     * Get the filter's available options.
     *
     * @param \Laravel\Nova\Http\Requests\NovaRequest $request
     * @return array
     */
    public function options(NovaRequest $request)
    {
        $statuses = \App\Models\OrderStatus::pluck('id', 'display_name')->toArray();
        return $statuses;
    }
}

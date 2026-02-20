<?php

namespace App\Nova\Filters;

use Illuminate\Http\Request;
use Laravel\Nova\Filters\Filter;

class DiagnosticsLogLevel extends Filter
{
    public $name = 'Log Level';

    public function apply(Request $request, $query, $value)
    {
        return $query->where('level', $value);
    }

    public function options(Request $request)
    {
        return [
            'Fatal' => 'fatal',
            'Error' => 'error',
            'VIP' => 'vip',
            'Info' => 'info',
            'Verbose' => 'verbose',
        ];
    }
}

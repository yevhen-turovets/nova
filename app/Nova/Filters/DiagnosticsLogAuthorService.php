<?php

namespace App\Nova\Filters;

use Illuminate\Http\Request;
use Laravel\Nova\Filters\Filter;

class DiagnosticsLogAuthorService extends Filter
{
    public $name = 'Author Service';

    public function apply(Request $request, $query, $value)
    {
        return $query->where('author_service', $value);
    }

    public function options(Request $request)
    {
        return \App\Models\DiagnosticsLog::select('author_service')->distinct()->pluck('author_service', 'author_service')->toArray();
    }
}
<?php

namespace App\Nova\Filters;

use Laravel\Nova\Filters\Filter;
use Illuminate\Http\Request;
use App\Models\OrderStatus;

class StatusFilter extends Filter
{
    public $name = 'Order Status';

    public $key = 'id';

    public $defaultValue = '0';

    public function apply(Request $request, $query, $value)
    {
        $statusId = $this->defaultValue;

        $url = $request->headers->get('referer');
        $str = parse_url($url, PHP_URL_QUERY);
        parse_str($str, $output);

        if (isset($output['status_id'])) {
            $statusId = $output['status_id'];
        }

        if ($statusId === '0') {
            return $query;
        }

        return $query->where('status_id',  $statusId);
    }

    public function options(Request $request, array $filters = [])
    {
        $statuses = OrderStatus::pluck('id', 'display_name')->toArray();
        return $statuses;
    }

    public function default()
    {
        return ['status_id' => 0];
    }

    public function currentValue($value)
    {
        $this->defaultValue = $value;
        return $this;
    }
}

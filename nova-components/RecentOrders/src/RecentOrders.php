<?php

namespace Webdeva\RecentOrders;

use Laravel\Nova\Card;
use Laravel\Nova\Http\Requests\NovaRequest;

class RecentOrders extends Card
{
    public $width = 'full';

    /**
     * Get the component name for the element.
     *
     * @return string
     */
    public function component()
    {
        return 'recent-orders'; // Ensure this matches your Vue component name
    }

    /**
     * Set data to be passed to the front-end component.
     *
     * @param array $recentOrders
     * @return $this
     */
    public function withOrders(array $recentOrders)
    {
        // Pass the data to the frontend via meta
        return $this->withMeta(['recentOrders' => $recentOrders]);
    }
}

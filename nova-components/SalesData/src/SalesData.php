<?php

namespace Webdeva\SalesData;

use Laravel\Nova\Card;

class SalesData extends Card
{
    /**
     * The width of the card (1/3, 1/2, or full).
     *
     * @var string
     */
    public $width = '1/4';

    function __construct($type = '1/4')
    {
        $this->width = $type;
    }

    /**
     * Get the component name for the element.
     *
     * @return string
     */
    public function component()
    {
        return 'sales-data';
    }

    /**
     * Set data to be passed to the front-end component.
     *
     * @return $this
     */
    public function withData($data)
    {
        return $this->withMeta(['data' => $data]);
    }
}

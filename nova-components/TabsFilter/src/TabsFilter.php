<?php

namespace Vendor\TabsFilter;

use Laravel\Nova\Card;

class TabsFilter extends Card
{
    /**
     * The width of the card (1/3, 1/2, or full).
     *
     * @var string
     */
    public $width = 'full';

    public function data(array $tabsTitle)
    {
        return $this->withMeta(['tabsTitle' => $tabsTitle]);
    }

    /** 
     * Get the component name for the element.
     *
     * @return string
     */
    public function component()
    {
        return 'tabs-filter';
    }
}

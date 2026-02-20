<?php

namespace Webdeva\Switch;

use Laravel\Nova\Fields\Field;

class SwitchComponent extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'switch';


    public function indexToggle($show)
    {
        return $this->withMeta([
            'index_toggle' => $show
        ]);
    }

    public function detailToggle($show)
    {
        return $this->withMeta([
            'detail_toggle' => $show
        ]);
    }

}

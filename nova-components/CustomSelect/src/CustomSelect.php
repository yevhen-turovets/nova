<?php

namespace Webdeva\CustomSelect;

use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;

class CustomSelect extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'custom-select';

    public function data(array $items)
    {
        return $this->withMeta(['items' => $items]);
    }

    public function asHtml(bool $asHtml)
    {
        return $this->withMeta(['asHtml' => $asHtml]);
    }
}

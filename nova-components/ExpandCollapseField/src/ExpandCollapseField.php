<?php

namespace DemoSuite\ExpandCollapseField;

use Laravel\Nova\Exceptions\HelperNotSupported;
use Laravel\Nova\Fields\Field;

class ExpandCollapseField extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'expand-collapse-field';

    public $copyable;

    public function asHtml()
    {
        if ($this->copyable) {
            throw new HelperNotSupported("The `asHtml` option is not available on fields set to `copyable`. Please remove the `copyable` method from the {$this->name} field to enable `asHtml`.");
        }

        $this->asHtml = true;

        return $this;
    }
}

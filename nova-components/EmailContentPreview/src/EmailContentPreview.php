<?php

namespace Webdeva\EmailContentPreview;

use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\SupportsDependentFields;

class EmailContentPreview extends Field
{
    use SupportsDependentFields;

    public $component = 'email-content-preview';

    public function data(array $data)
    {
        return $this->withMeta(['data' => $data]);
    }

    public function fillAttributeFromRequest(NovaRequest $request, $requestAttribute, $model, $attribute)
    {
        $model->forceFill([
            'html_heading' => $request->input('html_heading'),
            'html_main_section' => $request->input('html_main_section'),
            'html_bottom_section' => $request->input('html_bottom_section'),
        ]);

        $model->save();
    }

}

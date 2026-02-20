<?php

namespace Webdeva\FormIo;

use Illuminate\Support\Facades\Log;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;

class FormIo extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'form-io';

    public function data(array $data)
    {
        return $this->withMeta(['data' => $data]);
    }

    public function fillAttributeFromRequest(NovaRequest $request, $requestAttribute, $model, $attribute)
    {
        $jsonData = json_decode($request->input('json'), true);

        if (empty($jsonData) || !isset($jsonData['components']) || count($jsonData['components']) === 0) {
            return;
        }

        $model->forceFill([
            'json' => json_encode($jsonData, JSON_PRETTY_PRINT),
        ]);

        $model->save();
    }
}

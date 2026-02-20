<?php

namespace Webdeva\RowField;

use Illuminate\Http\Resources\MissingValue;
use Illuminate\Support\Collection;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;

class RowField extends Field
{


    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'row-field';

    public $fields = [];

    public function __construct($name, array $fields, $attribute = null, $resolveCallback = null)
    {
        $this->onlyOnForms();
        parent::__construct($name);
        $this->fields = $this->prepareFields($fields);
    }

    public function withoutLabels()
    {
        return $this->withMeta(['withoutLabels' => true]);
    }

    public function requiredField()
    {
        return $this->withMeta(['required' => true]);
    }

    public function resolve($resource, $attribute = null)
    {

        $this->fields->each(function ($field) use ($resource) {
            $field->resolve($resource);
        });


        $this->withMeta(['fields' => $this->fields->toArray()]);
    }

    protected function prepareFields($fields)
    {
        $fields = is_callable($fields) ? $fields() : $fields;

        return collect($fields);
    }

    public function fill(NovaRequest $request, $model)
    {

        return $this->fields->each(function ($field) use ($request, $model) {
            $field->fill($request, $model);
        });
    }

}

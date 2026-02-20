<?php

namespace App\Nova\Actions;

use App\Models\ApiKey;
use Laravel\Nova\Actions\Action;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class GenerateApiKey extends Action
{
    use InteractsWithQueue, Queueable;

    /**
     * Виконання дії
     *
     * @param  \Laravel\Nova\Fields\ActionFields  $fields
     * @param  \Illuminate\Database\Eloquent\Collection  $models
     * @return mixed
     */
    public function handle(ActionFields $fields, $models)
    {
        foreach ($models as $model) {
            $model->key = ApiKey::generateKey();
            $model->save();
        }

        return Action::message('API Key Generated!');
    }

    /**
     * Поля для екшену
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [];
    }
}

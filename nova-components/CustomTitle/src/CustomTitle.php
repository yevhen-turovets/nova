<?php

namespace Webdeva\CustomTitle;

use Formfeed\ResourceCards\ResourceCard;
use Laravel\Nova\Http\Requests\NovaRequest;

class CustomTitle extends ResourceCard
{
    /**
     * The width of the card (1/3, 1/2, or full).
     *
     * @var string
     */
    public $width = 'full';

    /**
     * Get the component name for the element.
     *
     * @return string
     */
    public function component()
    {
        return 'custom-title';
    }

    public function data(array $titleData)
    {
        $request = app(NovaRequest::class);
        
        $mergedData = array_merge($titleData, [
            'showBackButton' => $titleData['showBackButton'] ?? in_array($request->display, ['create', 'update', 'detail']),
            'display' => $request->display
        ]);

        return $this->withMeta(['data' => $mergedData]);
    }
}

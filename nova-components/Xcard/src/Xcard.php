<?php

namespace Webdeva\Xcard;

use Laravel\Nova\Card;
use Laravel\Nova\Nova;
use Webdeva\Xcard\OverviewService;

class Xcard extends Card
{
    /**
     * The width of the card (1/3, 1/2, or full).
     *
     * @var string
     */
    public $width = 'full';

    function __construct($type)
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
        return 'xcard';
    }

    /**
     * Boot the card (if necessary).
     */
    public function boot()
    {
        Nova::script('x-card', __DIR__ . '/../dist/js/tool.js');

        // Provide some data globally to the front-end
        Nova::provideToScript([
            'xcard' => [ // Provide data with a key
                'cdata' => [
                    'brand' => "again"
                ],
            ],
        ]);
    }

    /**
     * Config method that handles the data logic based on the $config array.
     */
    public function config($config)
    {
        // Check if the service is defined in the config
        if (isset($config['service']) && class_exists('Webdeva\\Xcard\\' . $config['service'])) {

            // Dynamically call the service based on the provided name
            $serviceClass = 'Webdeva\\Xcard\\' . $config['service'];
            $serviceInstance = new $serviceClass(); // Create instance of service

            // Check if the service has a `getData` method
            if (method_exists($serviceInstance, 'getData')) {
                // Call the getData method and retrieve the data
                $params = array();
                if(isset($config['data'])){
                    $params = $config['data'];
                }
                $serviceData = $serviceInstance->getData($params);

                // Merge the service data into the meta information
                return $this->withMeta([
                    "config" => $config,
                    "serviceData" => $serviceData // Add the data from the service
                ]);
            }
        }

        // Default behavior when no service is found or the method is missing
        return $this->withMeta([
            "config" => $config,
            "serviceData" => [] // Empty array if no service data
        ]);
    }
}

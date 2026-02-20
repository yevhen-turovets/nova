<?php

namespace Webdeva\Xcard;

use App\Models\Product;

class SellerService
{

    public function getData($data)
    {

        return $data;
    }

    public function cardData($params)
    {
        if (isset($params['metricType'])) {
            switch ($params['metricType']) {
                case 'payout':
                    return ["heading" => "Payout Balance",
                        "range" => "Jan 1 - Dec 31",
                        "stats" => "$15,099",
                        "change" => "33.77",
                        "vs" => "2023",
                        "highlighted" => "#D41F79"
                    ];
                    break;
                case 'open-orders':
                    return ["heading" => "Open Orders",
                        "range" => "Dec 19",
                        "stats" => "8",
                        "change" => "3.8",
                        "vs" => "yesterday"
                    ];
                    break;
                case 'delayed-order-ratio':
                    return ["heading" => "Delayed Orders Ratio",
                        "range" => "Dec 16 - Dec 22",
                        "stats" => "0.11%",
                        "change" => "2.7",
                        "vs" => "last 30 days"
                    ];
                    break;
                case 'months-profit':
                    return ["heading" => "Month's Profit",
                        "range" => "Dec 1 - Dec 31",
                        "stats" => "$8,404",
                        "change" => "13.87%",
                        "vs" => "last 30 days"
                    ];
                    break;


                default:
                    return ["heading" => "Payout Balance",
                        "range" => "Jan 1 - Dec 31",
                        "stats" => "$15,099",
                        "change" => "33.77",
                        "vs" => "2023"
                    ];
                    break;
            }
        } else {
            return [];
        }
    }

}

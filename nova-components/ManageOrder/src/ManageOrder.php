<?php

namespace Vendor\ManageOrder;

use Illuminate\Http\Request;
use Laravel\Nova\Menu\MenuSection;
use Laravel\Nova\Nova;
use Laravel\Nova\Tool;

class ManageOrder extends Tool
{
    /**
     * Perform any tasks that need to happen when the tool is booted.
     *
     * @return void
     */
    public function boot()
    {
        Nova::script('manage-order', __DIR__ . '/../dist/js/tool.js');
        Nova::style('manage-order', __DIR__ . '/../dist/css/tool.css');

        Nova::provideToScript([
            'orderId' => request()->query('orderId'),
        ]);
    }

    /**
     * Build the menu that renders the navigation links for the tool.
     *
     * @param \Illuminate\Http\Request $request
     * @return mixed
     */
    public function menu(Request $request)
    {
        return MenuSection::make('Manage Order')
            ->path('/manage-order')
            ->icon('server');
    }

}

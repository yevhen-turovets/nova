<?php

namespace App\Nova;

use Laravel\Nova\Menu\MenuItem;

class CustomMenuItem extends MenuItem
{
    public function __construct($name, $path)
    {
        parent::__construct($name);

        $this->path($path)
             ->withMeta(['component' => 'custom-menu-item']);
    }
}

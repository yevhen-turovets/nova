<?php

declare(strict_types=1);

namespace Webdeva\Tabs\Tests\Feature;

use Webdeva\Tabs\Tabs;
use Webdeva\Tabs\Tests\TestCase;

class TabsTest extends TestCase
{
    public function testCanMakeTabsObject(): void
    {
        $tabs = Tabs::make([]);

        self::assertInstanceOf(Tabs::class, $tabs);
    }
}

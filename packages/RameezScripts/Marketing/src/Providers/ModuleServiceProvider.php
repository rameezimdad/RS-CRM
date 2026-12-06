<?php

namespace RameezScripts\Marketing\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\Marketing\Models\Campaign;
use RameezScripts\Marketing\Models\Event;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Define the module's array.
     *
     * @var array
     */
    protected $models = [
        Event::class,
        Campaign::class,
    ];
}

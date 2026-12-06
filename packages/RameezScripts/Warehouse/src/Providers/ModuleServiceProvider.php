<?php

namespace RameezScripts\Warehouse\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\Warehouse\Models\Location;
use RameezScripts\Warehouse\Models\Warehouse;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Location::class,
        Warehouse::class,
    ];
}

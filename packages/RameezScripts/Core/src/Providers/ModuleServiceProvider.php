<?php

namespace RameezScripts\Core\Providers;

use RameezScripts\Core\Models\CoreConfig;
use RameezScripts\Core\Models\Country;
use RameezScripts\Core\Models\CountryState;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        CoreConfig::class,
        Country::class,
        CountryState::class,
    ];
}

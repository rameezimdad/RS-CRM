<?php

namespace RameezScripts\Contact\Providers;

use RameezScripts\Contact\Models\Organization;
use RameezScripts\Contact\Models\Person;
use RameezScripts\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Person::class,
        Organization::class,
    ];
}

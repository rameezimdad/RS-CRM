<?php

namespace RameezScripts\WebForm\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\WebForm\Models\WebForm;
use RameezScripts\WebForm\Models\WebFormAttribute;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        WebForm::class,
        WebFormAttribute::class,
    ];
}

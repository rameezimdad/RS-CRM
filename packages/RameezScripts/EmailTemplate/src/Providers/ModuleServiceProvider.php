<?php

namespace RameezScripts\EmailTemplate\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\EmailTemplate\Models\EmailTemplate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        EmailTemplate::class,
    ];
}

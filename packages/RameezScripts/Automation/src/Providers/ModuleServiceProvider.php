<?php

namespace RameezScripts\Automation\Providers;

use RameezScripts\Automation\Models\Webhook;
use RameezScripts\Automation\Models\Workflow;
use RameezScripts\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Define the modals to map with this module.
     *
     * @var array
     */
    protected $models = [
        Workflow::class,
        Webhook::class,
    ];
}

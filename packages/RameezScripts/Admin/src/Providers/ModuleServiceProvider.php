<?php

namespace RameezScripts\Admin\Providers;

use RameezScripts\Admin\Models\Notification;
use RameezScripts\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Notification::class,
    ];
}

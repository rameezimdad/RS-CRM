<?php

namespace RameezScripts\Activity\Providers;

use RameezScripts\Activity\Models\Activity;
use RameezScripts\Activity\Models\File;
use RameezScripts\Activity\Models\Participant;
use RameezScripts\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Activity::class,
        File::class,
        Participant::class,
    ];
}

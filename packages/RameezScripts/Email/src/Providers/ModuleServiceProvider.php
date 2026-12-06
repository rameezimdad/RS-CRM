<?php

namespace RameezScripts\Email\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\Email\Models\Attachment;
use RameezScripts\Email\Models\Email;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Email::class,
        Attachment::class,
    ];
}

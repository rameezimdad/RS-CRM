<?php

namespace RameezScripts\Tag\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\Tag\Models\Tag;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Tag::class,
    ];
}

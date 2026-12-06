<?php

namespace RameezScripts\DataGrid\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\DataGrid\Models\SavedFilter;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        SavedFilter::class,
    ];
}

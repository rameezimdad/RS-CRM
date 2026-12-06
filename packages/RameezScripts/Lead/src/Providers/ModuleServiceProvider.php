<?php

namespace RameezScripts\Lead\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\Lead\Models\Lead;
use RameezScripts\Lead\Models\Pipeline;
use RameezScripts\Lead\Models\Product;
use RameezScripts\Lead\Models\Source;
use RameezScripts\Lead\Models\Stage;
use RameezScripts\Lead\Models\Type;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Lead::class,
        Pipeline::class,
        Product::class,
        Source::class,
        Stage::class,
        Type::class,
    ];
}

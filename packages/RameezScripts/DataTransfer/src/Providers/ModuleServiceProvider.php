<?php

namespace RameezScripts\DataTransfer\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\DataTransfer\Models\Import;
use RameezScripts\DataTransfer\Models\ImportBatch;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Define models to map with repository interfaces.
     *
     * @var array
     */
    protected $models = [
        Import::class,
        ImportBatch::class,
    ];
}

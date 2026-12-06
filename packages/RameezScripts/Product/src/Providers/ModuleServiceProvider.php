<?php

namespace RameezScripts\Product\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\Product\Models\Product;
use RameezScripts\Product\Models\ProductInventory;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Product::class,
        ProductInventory::class,
    ];
}

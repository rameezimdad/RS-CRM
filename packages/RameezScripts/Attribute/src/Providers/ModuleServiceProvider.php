<?php

namespace RameezScripts\Attribute\Providers;

use RameezScripts\Attribute\Models\Attribute;
use RameezScripts\Attribute\Models\AttributeOption;
use RameezScripts\Attribute\Models\AttributeValue;
use RameezScripts\Core\Providers\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * @var array{
     *  0: class-string<Attribute>,
     *  1: class-string<AttributeOption>,
     *  2: class-string<AttributeValue>
     * }
     */
    protected $models = [
        Attribute::class,
        AttributeOption::class,
        AttributeValue::class,
    ];
}

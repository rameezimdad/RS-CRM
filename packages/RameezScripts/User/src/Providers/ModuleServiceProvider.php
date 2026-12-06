<?php

namespace RameezScripts\User\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\User\Models\Group;
use RameezScripts\User\Models\Role;
use RameezScripts\User\Models\User;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Group::class,
        Role::class,
        User::class,
    ];
}

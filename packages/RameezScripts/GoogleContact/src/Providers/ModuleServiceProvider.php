<?php

namespace RameezScripts\GoogleContact\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\GoogleContact\Models\ContactExportBatch;
use RameezScripts\GoogleContact\Models\ContactExportBatchItem;
use RameezScripts\GoogleContact\Models\GoogleContactAccount;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        GoogleContactAccount::class,
        ContactExportBatch::class,
        ContactExportBatchItem::class,
    ];
}

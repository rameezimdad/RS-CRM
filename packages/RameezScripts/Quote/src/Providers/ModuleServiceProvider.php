<?php

namespace RameezScripts\Quote\Providers;

use RameezScripts\Core\Providers\BaseModuleServiceProvider;
use RameezScripts\Quote\Models\Quote;
use RameezScripts\Quote\Models\QuoteItem;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Quote::class,
        QuoteItem::class,
    ];
}

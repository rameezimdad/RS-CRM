<?php

use RameezScripts\Admin\Providers\ModuleServiceProvider as AdminModuleServiceProvider;
use RameezScripts\Attribute\Providers\ModuleServiceProvider as AttributeModuleServiceProvider;
use RameezScripts\Automation\Providers\ModuleServiceProvider as AutomationModuleServiceProvider;
use RameezScripts\Contact\Providers\ModuleServiceProvider as ContactModuleServiceProvider;
use RameezScripts\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use RameezScripts\DataGrid\Providers\ModuleServiceProvider as DataGridModuleServiceProvider;
use RameezScripts\DataTransfer\Providers\ModuleServiceProvider as DataTransferModuleServiceProvider;
use RameezScripts\Email\Providers\ModuleServiceProvider as EmailModuleServiceProvider;
use RameezScripts\EmailTemplate\Providers\ModuleServiceProvider as EmailTemplateModuleServiceProvider;
use RameezScripts\Lead\Providers\ModuleServiceProvider as LeadModuleServiceProvider;
use RameezScripts\Product\Providers\ModuleServiceProvider as ProductModuleServiceProvider;
use RameezScripts\Quote\Providers\ModuleServiceProvider as QuoteModuleServiceProvider;
use RameezScripts\Tag\Providers\ModuleServiceProvider as TagModuleServiceProvider;
use RameezScripts\User\Providers\ModuleServiceProvider as UserModuleServiceProvider;
use RameezScripts\Warehouse\Providers\ModuleServiceProvider as WarehouseModuleServiceProvider;
use RameezScripts\WebForm\Providers\ModuleServiceProvider as WebFormModuleServiceProvider;

return [
    'modules' => [
        DataTransferModuleServiceProvider::class,
        AdminModuleServiceProvider::class,
        AttributeModuleServiceProvider::class,
        AutomationModuleServiceProvider::class,
        ContactModuleServiceProvider::class,
        CoreModuleServiceProvider::class,
        DataGridModuleServiceProvider::class,
        EmailTemplateModuleServiceProvider::class,
        EmailModuleServiceProvider::class,
        LeadModuleServiceProvider::class,
        ProductModuleServiceProvider::class,
        QuoteModuleServiceProvider::class,
        TagModuleServiceProvider::class,
        UserModuleServiceProvider::class,
        WarehouseModuleServiceProvider::class,
        WebFormModuleServiceProvider::class,
        DataTransferModuleServiceProvider::class,
    ],

    'register_route_models' => true,
];

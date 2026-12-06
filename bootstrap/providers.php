<?php

use App\Providers\AppServiceProvider;
use Barryvdh\DomPDF\ServiceProvider;
use Konekt\Concord\ConcordServiceProvider;
use Prettus\Repository\Providers\RepositoryServiceProvider;
use RameezScripts\Activity\Providers\ActivityServiceProvider;
use RameezScripts\Admin\Providers\AdminServiceProvider;
use RameezScripts\Attribute\Providers\AttributeServiceProvider;
use RameezScripts\Automation\Providers\WorkflowServiceProvider;
use RameezScripts\Contact\Providers\ContactServiceProvider;
use RameezScripts\Core\Providers\CoreServiceProvider;
use RameezScripts\DataGrid\Providers\DataGridServiceProvider;
use RameezScripts\DataTransfer\Providers\DataTransferServiceProvider;
use RameezScripts\Email\Providers\EmailServiceProvider;
use RameezScripts\EmailTemplate\Providers\EmailTemplateServiceProvider;
use RameezScripts\GoogleContact\Providers\GoogleContactServiceProvider;
use RameezScripts\Installer\Providers\InstallerServiceProvider;
use RameezScripts\Lead\Providers\LeadServiceProvider;
use RameezScripts\Marketing\Providers\MarketingServiceProvider;
use RameezScripts\Product\Providers\ProductServiceProvider;
use RameezScripts\Quote\Providers\QuoteServiceProvider;
use RameezScripts\Tag\Providers\TagServiceProvider;
use RameezScripts\User\Providers\UserServiceProvider;
use RameezScripts\Warehouse\Providers\WarehouseServiceProvider;
use RameezScripts\WebForm\Providers\WebFormServiceProvider;

return [
    /*
     * Package Service Providers...
     */
    ServiceProvider::class,
    ConcordServiceProvider::class,
    RepositoryServiceProvider::class,

    /*
     * Application Service Providers...
     */
    AppServiceProvider::class,

    /*
     * RameezScripts Service Providers...
     */
    ActivityServiceProvider::class,
    AdminServiceProvider::class,
    AttributeServiceProvider::class,
    WorkflowServiceProvider::class,
    ContactServiceProvider::class,
    CoreServiceProvider::class,
    DataGridServiceProvider::class,
    DataTransferServiceProvider::class,
    EmailTemplateServiceProvider::class,
    EmailServiceProvider::class,
    GoogleContactServiceProvider::class,
    MarketingServiceProvider::class,
    InstallerServiceProvider::class,
    LeadServiceProvider::class,
    ProductServiceProvider::class,
    QuoteServiceProvider::class,
    TagServiceProvider::class,
    UserServiceProvider::class,
    WarehouseServiceProvider::class,
    WebFormServiceProvider::class,
];

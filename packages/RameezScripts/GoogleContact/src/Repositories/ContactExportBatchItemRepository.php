<?php

namespace RameezScripts\GoogleContact\Repositories;

use RameezScripts\Core\Eloquent\Repository;
use RameezScripts\GoogleContact\Contracts\ContactExportBatchItem;

class ContactExportBatchItemRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ContactExportBatchItem::class;
    }
}

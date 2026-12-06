<?php

namespace RameezScripts\GoogleContact\Repositories;

use RameezScripts\Core\Eloquent\Repository;
use RameezScripts\GoogleContact\Contracts\ContactExportBatch;

class ContactExportBatchRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ContactExportBatch::class;
    }
}

<?php

namespace RameezScripts\DataTransfer\Repositories;

use RameezScripts\Core\Eloquent\Repository;
use RameezScripts\DataTransfer\Contracts\ImportBatch;

class ImportBatchRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ImportBatch::class;
    }
}

<?php

namespace RameezScripts\DataTransfer\Repositories;

use RameezScripts\Core\Eloquent\Repository;
use RameezScripts\DataTransfer\Contracts\Import;

class ImportRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Import::class;
    }
}

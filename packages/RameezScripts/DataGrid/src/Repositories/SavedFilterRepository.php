<?php

namespace RameezScripts\DataGrid\Repositories;

use RameezScripts\Core\Eloquent\Repository;
use RameezScripts\DataGrid\Contracts\SavedFilter;

class SavedFilterRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return SavedFilter::class;
    }
}

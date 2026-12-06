<?php

namespace RameezScripts\Lead\Repositories;

use RameezScripts\Core\Eloquent\Repository;

class StageRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\Lead\Contracts\Stage';
    }
}

<?php

namespace RameezScripts\User\Repositories;

use RameezScripts\Core\Eloquent\Repository;

class GroupRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\User\Contracts\Group';
    }
}

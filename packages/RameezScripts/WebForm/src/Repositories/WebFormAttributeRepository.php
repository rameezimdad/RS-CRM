<?php

namespace RameezScripts\WebForm\Repositories;

use RameezScripts\Core\Eloquent\Repository;

class WebFormAttributeRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\WebForm\Contracts\WebFormAttribute';
    }
}

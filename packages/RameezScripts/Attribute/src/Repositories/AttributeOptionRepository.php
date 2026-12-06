<?php

namespace RameezScripts\Attribute\Repositories;

use RameezScripts\Core\Eloquent\Repository;

class AttributeOptionRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\Attribute\Contracts\AttributeOption';
    }
}

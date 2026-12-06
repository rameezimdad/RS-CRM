<?php

namespace RameezScripts\Core\Repositories;

use Prettus\Repository\Traits\CacheableRepository;
use RameezScripts\Core\Eloquent\Repository;

class CountryStateRepository extends Repository
{
    use CacheableRepository;

    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\Core\Contracts\CountryState';
    }
}

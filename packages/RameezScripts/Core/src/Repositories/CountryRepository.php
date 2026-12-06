<?php

namespace RameezScripts\Core\Repositories;

use Prettus\Repository\Traits\CacheableRepository;
use RameezScripts\Core\Eloquent\Repository;

class CountryRepository extends Repository
{
    use CacheableRepository;

    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\Core\Contracts\Country';
    }
}

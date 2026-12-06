<?php

namespace RameezScripts\Activity\Repositories;

use RameezScripts\Activity\Contracts\File;
use RameezScripts\Core\Eloquent\Repository;

class FileRepository extends Repository
{
    /**
     * Specify model class name.
     *
     * @return mixed
     */
    public function model()
    {
        return File::class;
    }
}

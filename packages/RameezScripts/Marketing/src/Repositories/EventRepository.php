<?php

namespace RameezScripts\Marketing\Repositories;

use RameezScripts\Core\Eloquent\Repository;
use RameezScripts\Marketing\Contracts\Event;

class EventRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return Event::class;
    }
}

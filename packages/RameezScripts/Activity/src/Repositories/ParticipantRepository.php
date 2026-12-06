<?php

namespace RameezScripts\Activity\Repositories;

use RameezScripts\Core\Eloquent\Repository;

class ParticipantRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\Activity\Contracts\Participant';
    }
}

<?php

namespace RameezScripts\Marketing\Repositories;

use RameezScripts\Core\Eloquent\Repository;
use RameezScripts\Marketing\Contracts\Campaign;

class CampaignRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return Campaign::class;
    }
}

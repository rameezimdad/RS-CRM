<?php

namespace RameezScripts\GoogleContact\Repositories;

use RameezScripts\Core\Eloquent\Repository;
use RameezScripts\GoogleContact\Contracts\GoogleContactAccount;

class GoogleContactAccountRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return GoogleContactAccount::class;
    }
}

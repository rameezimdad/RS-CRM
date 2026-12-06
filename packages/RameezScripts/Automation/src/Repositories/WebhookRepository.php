<?php

namespace RameezScripts\Automation\Repositories;

use RameezScripts\Automation\Contracts\Webhook;
use RameezScripts\Core\Eloquent\Repository;

class WebhookRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return Webhook::class;
    }
}

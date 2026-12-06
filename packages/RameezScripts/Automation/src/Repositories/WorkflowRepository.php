<?php

namespace RameezScripts\Automation\Repositories;

use RameezScripts\Automation\Contracts\Workflow;
use RameezScripts\Core\Eloquent\Repository;

class WorkflowRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return Workflow::class;
    }
}

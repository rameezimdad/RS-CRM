<?php

namespace RameezScripts\EmailTemplate\Repositories;

use RameezScripts\Core\Eloquent\Repository;

class EmailTemplateRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\EmailTemplate\Contracts\EmailTemplate';
    }
}

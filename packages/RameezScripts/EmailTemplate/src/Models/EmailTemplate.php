<?php

namespace RameezScripts\EmailTemplate\Models;

use Illuminate\Database\Eloquent\Model;
use RameezScripts\EmailTemplate\Contracts\EmailTemplate as EmailTemplateContract;

class EmailTemplate extends Model implements EmailTemplateContract
{
    protected $fillable = [
        'name',
        'subject',
        'content',
    ];
}

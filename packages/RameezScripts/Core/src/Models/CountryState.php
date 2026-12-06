<?php

namespace RameezScripts\Core\Models;

use Illuminate\Database\Eloquent\Model;
use RameezScripts\Core\Contracts\CountryState as CountryStateContract;

class CountryState extends Model implements CountryStateContract
{
    public $timestamps = false;
}

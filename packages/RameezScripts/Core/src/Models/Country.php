<?php

namespace RameezScripts\Core\Models;

use Illuminate\Database\Eloquent\Model;
use RameezScripts\Core\Contracts\Country as CountryContract;

class Country extends Model implements CountryContract
{
    public $timestamps = false;
}

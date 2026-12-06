<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RameezScripts\Installer\Database\Seeders\DatabaseSeeder as RameezScriptsDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RameezScriptsDatabaseSeeder::class);
    }
}

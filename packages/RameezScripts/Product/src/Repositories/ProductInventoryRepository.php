<?php

namespace RameezScripts\Product\Repositories;

use RameezScripts\Core\Eloquent\Repository;

class ProductInventoryRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return mixed
     */
    public function model()
    {
        return 'RameezScripts\Product\Contracts\ProductInventory';
    }
}

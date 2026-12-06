<?php

namespace RameezScripts\Admin\Http\Controllers\Products;

use RameezScripts\Activity\Repositories\ActivityRepository;
use RameezScripts\Admin\Http\Controllers\Controller;
use RameezScripts\Admin\Traits\HandlesActivityTimeline;

class ActivityController extends Controller
{
    use HandlesActivityTimeline;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected ActivityRepository $activityRepository
    ) {}

    /**
     * The pivot linking activities to the product.
     */
    protected function timelinePivot(): array
    {
        return ['table' => 'product_activities', 'foreign' => 'product_id'];
    }
}

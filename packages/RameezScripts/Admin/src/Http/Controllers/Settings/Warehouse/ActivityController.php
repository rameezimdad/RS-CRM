<?php

namespace RameezScripts\Admin\Http\Controllers\Settings\Warehouse;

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
     * The pivot linking activities to the warehouse.
     */
    protected function timelinePivot(): array
    {
        return ['table' => 'warehouse_activities', 'foreign' => 'warehouse_id'];
    }
}

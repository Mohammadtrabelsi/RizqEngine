<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public function __construct(private readonly ActivityLogService $activities) {}

    public function index()
    {
        abort_if(Gate::denies('access_activity_logs'), 403);

        return view('activitylog.index');

    }

    public function show(Activity $activity)
    {
        abort_if(Gate::denies('access_activity_logs'), 403);

        $activity = $this->activities->loadForShow($activity);
        $changeSet = $this->activities->changeSet($activity);

        return view('activitylog.show', compact('activity', 'changeSet'));
    }
}

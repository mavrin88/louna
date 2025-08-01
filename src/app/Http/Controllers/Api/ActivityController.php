<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Activity\StoreActivityRequest;
use App\Http\Resources\Activities\ActivitiesResource;
use App\Http\Responses\ErrorResponse;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function store(StoreActivityRequest $request): ActivitiesResource|ErrorResponse
    {
        if ($request->geParentId()) {
            $parent = Activity::find($request->geParentId());

            if ($parent->depth >= 2) {
                return new ErrorResponse('Максимальная вложенность категорий — 3 уровня (включая корень)', 422);
            }
        }

        $activity = new Activity();
        $activity->name = $request->geActivityName();

        if ($request->geParentId()) {
            $parent->appendNode($activity);
        } else {
            $activity->saveAsRoot();
        }

        return new ActivitiesResource($activity);
    }
}

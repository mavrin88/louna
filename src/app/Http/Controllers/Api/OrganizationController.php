<?php

namespace App\Http\Controllers\Api;

use App\Helpers\GeoHelper;
use App\Http\Requests\Organization\CoordinateSearchRequest;
use App\Http\Responses\NotFoundResponse;
use App\Models\Activity;
use App\Models\Organization;
use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\SearchByNameRequest;
use App\Http\Resources\Organization\OrganizationResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrganizationController extends Controller
{
    public function show($id)
    {
        $organization = Organization::with('activities', 'building', 'phoneNumbers')
            ->find($id);

        return new OrganizationResource($organization);
    }

    public function searchByName(SearchByNameRequest $request): AnonymousResourceCollection
    {
        $query = $request->getOrganizationName();

        $organizations = Organization::with('activities', 'building', 'phoneNumbers')
            ->where('name', 'like', "%$query%")
            ->get();

        return OrganizationResource::collection($organizations);
    }

    public function byBuilding($buildingId): AnonymousResourceCollection
    {
        $organizations = Organization::with('activities', 'building', 'phoneNumbers')
            ->where('building_id', $buildingId)
            ->get();

        return OrganizationResource::collection($organizations);
    }

    public function byActivity($activityId): AnonymousResourceCollection|NotFoundResponse
    {
        $activity = Activity::find($activityId);

        if (!$activity){
            return new NotFoundResponse('Не найден');
        }

        $descendantIds = $activity->descendants()->pluck('id')->push($activity->id);

        $organizations = Organization::with('activities', 'building', 'phoneNumbers')
            ->whereHas('activities', function ($q) use ($descendantIds) {
                $q->whereIn('activities.id', $descendantIds);
            })
            ->get();


        return OrganizationResource::collection($organizations);
    }

    public function byCoordinates(CoordinateSearchRequest $request): AnonymousResourceCollection|NotFoundResponse
    {
        $buildingsIds = GeoHelper::getNearbyBuildingIds(
            $request->getLatitude(),
            $request->getLongitude(),
            $request->getRadius(),
        );

        $organizations = Organization::with('activities', 'building', 'phoneNumbers')
            ->whereIn('building_id', $buildingsIds)
            ->get();

        return OrganizationResource::collection($organizations);
    }

}

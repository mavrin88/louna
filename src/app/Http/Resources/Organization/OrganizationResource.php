<?php

namespace App\Http\Resources\Organization;

use App\Models\Organization;
use Illuminate\Http\Request;
use App\Http\Resources\Phones\PhoneResource;
use App\Http\Resources\BaseTypedResource;
use App\Http\Resources\Building\BuildingResource;
use App\Http\Resources\Activities\ActivitiesResource;

class OrganizationResource extends BaseTypedResource
{
    /**
     * @extends BaseTypedResource<Organization>
     */
    public function toArray(Request $request): array
    {
        /** @var Organization $model */
        $model = $this->getResource();

        return [
            'id'     => $model->id,
            'name'  => $model->name,
            'created_at'  => $model->created_at,
            'building'  => BuildingResource::make($model->building),
            'activities'  => ActivitiesResource::collection($model->activities),
            'phones'  => PhoneResource::collection($model->phoneNumbers),
        ];
    }
}

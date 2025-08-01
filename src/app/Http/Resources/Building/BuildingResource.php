<?php

namespace App\Http\Resources\Building;

use App\Models\Building;
use Illuminate\Http\Request;
use App\Http\Resources\BaseTypedResource;

class BuildingResource extends BaseTypedResource
{
    /**
     * @extends BaseTypedResource<Building>
     */
    public function toArray(Request $request): array
    {
        /** @var Building $model */
        $model = $this->getResource();

        return [
            'id'     => $model->id,
            'address'  => $model->address,
            'latitude'  => $model->latitude,
            'longitude'  => $model->longitude,
            'created_at'  => $model->created_at,
        ];
    }
}

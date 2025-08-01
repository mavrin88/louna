<?php

namespace App\Http\Resources\Activities;

use App\Models\Activity;
use Illuminate\Http\Request;
use App\Http\Resources\BaseTypedResource;

class ActivitiesResource extends BaseTypedResource
{
    /**
     * @extends BaseTypedResource<Activity>
     */
    public function toArray(Request $request): array
    {
        /** @var Activity $model */
        $model = $this->getResource();

        return [
            'id'     => $model->id,
            'name'  => $model->name,
            'created_at'  => $model->created_at,
        ];
    }
}

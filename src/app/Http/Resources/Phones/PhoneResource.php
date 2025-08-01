<?php

namespace App\Http\Resources\Phones;

use Illuminate\Http\Request;
use App\Models\OrganizationPhoneNumber;
use App\Http\Resources\BaseTypedResource;

class PhoneResource extends BaseTypedResource
{
    /**
     * @extends BaseTypedResource<OrganizationPhoneNumber>
     */
    public function toArray(Request $request): array
    {
        /** @var OrganizationPhoneNumber $model */
        $model = $this->getResource();

        return [
            'id'     => $model->id,
            'phone_number'  => $model->phone_number,
        ];
    }
}

<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class GeoHelper
{
    public static function getNearbyBuildingIds(float $latitude, float $longitude, float $radius)
    {
        return DB::table('buildings')
            ->select('id')
            ->selectRaw(
                "6371 * acos(cos(radians(?)) * cos(radians(latitude))
                * cos(radians(longitude) - radians(?)) + sin(radians(?))
                * sin(radians(latitude))) AS distance",
                [$latitude, $longitude, $latitude]
            )
            ->having('distance', '<=', $radius)
            ->get()
            ->pluck('id');
    }
}

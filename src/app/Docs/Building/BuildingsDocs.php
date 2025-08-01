<?php

namespace App\Docs\Building;

/**
 * @OA\Get(
 *     path="/buildings",
 *     summary="Получить список всех зданий",
 *     tags={"Buildings"},
 *     security={{"api_key":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Список зданий",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(
 *                 type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="address", type="string", example="ул. Ленина, д. 10"),
 *                 @OA\Property(property="latitude", type="number", format="float", example=47.123456),
 *                 @OA\Property(property="longitude", type="number", format="float", example=39.654321),
 *                 @OA\Property(property="created_at", type="string", format="date-time", example="2025-08-01T09:00:00Z")
 *             )
 *         )
 *     )
 * )
 */
class BuildingsDocs
{

}

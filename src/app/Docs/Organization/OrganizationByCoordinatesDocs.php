<?php

namespace App\Docs\Organization;

/**
 * @OA\Get(
 *     path="/organizations/by-coordinates",
 *     summary="Получить организации по координатам и радиусу",
 *     tags={"Organizations"},
 *     @OA\Parameter(
 *         name="latitude",
 *         in="query",
 *         required=true,
 *         description="Широта (latitude)",
 *         @OA\Schema(type="number", format="float", example=45.123456)
 *     ),
 *     @OA\Parameter(
 *         name="longitude",
 *         in="query",
 *         required=true,
 *         description="Долгота (longitude)",
 *         @OA\Schema(type="number", format="float", example=38.654321)
 *     ),
 *     @OA\Parameter(
 *         name="radius",
 *         in="query",
 *         required=true,
 *         description="Радиус поиска в метрах",
 *         @OA\Schema(type="integer", example=1000)
 *     ),
 *     security={{"api_key":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Список организаций рядом с указанными координатами",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="data", type="array",
 *                 @OA\Items(type="object",
 *                     @OA\Property(property="id", type="integer", example=1),
 *                     @OA\Property(property="name", type="string", example="Компания"),
 *                     @OA\Property(property="created_at", type="string", format="date-time", example="2025-07-30T12:00:00Z"),

 *                     @OA\Property(property="building", type="object",
 *                         @OA\Property(property="id", type="integer", example=2),
 *                         @OA\Property(property="address", type="string", example="ул. Ленина, 1"),
 *                         @OA\Property(property="latitude", type="number", format="float", example=45.123456),
 *                         @OA\Property(property="longitude", type="number", format="float", example=38.654321),
 *                         @OA\Property(property="created_at", type="string", format="date-time", example="2025-07-20T08:30:00Z"),
 *                     ),

 *                     @OA\Property(property="activities", type="array",
 *                         @OA\Items(type="object",
 *                             @OA\Property(property="id", type="integer", example=5),
 *                             @OA\Property(property="name", type="string", example="Строительство"),
 *                             @OA\Property(property="created_at", type="string", format="date-time", example="2025-06-15T10:15:00Z"),
 *                         )
 *                     ),

 *                     @OA\Property(property="phones", type="array",
 *                         @OA\Items(type="object",
 *                             @OA\Property(property="id", type="integer", example=7),
 *                             @OA\Property(property="phone_number", type="string", example="+7 123 456 7890"),
 *                         )
 *                     ),
 *                 )
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Ошибка валидации координат или радиуса",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Ошибка валидации данных"),
 *             @OA\Property(property="errors", type="object")
 *         )
 *     )
 * )
 */

class OrganizationByCoordinatesDocs
{

}

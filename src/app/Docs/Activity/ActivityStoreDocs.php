<?php

namespace App\Docs\Activity;

/**
 * @OA\Post(
 *     path="/activities",
 *     summary="Создать новую активность",
 *     tags={"Activities"},
 *     security={{"api_key":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name"},
 *             @OA\Property(
 *                 property="name",
 *                 type="string",
 *                 example="Запчасти",
 *                 description="Название новой активности"
 *             ),
 *             @OA\Property(
 *                 property="parent_id",
 *                 type="integer",
 *                 nullable=true,
 *                 example=10,
 *                 description="ID родительской активности. Необязательное поле. Если задано — должно существовать."
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Активность успешно создана",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer", example=15),
 *                 @OA\Property(property="name", type="string", example="Запчасти"),
 *                 @OA\Property(property="created_at", type="string", format="date-time", example="2025-08-01T08:30:00Z")
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Ошибка валидации или превышена вложенность",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Ошибка валидации данных или превышена вложенность"),
 *             @OA\Property(property="errors", type="object",
 *                 @OA\Property(property="name", type="array",
 *                     @OA\Items(type="string", example="Поле 'Название деятельности' обязательно для заполнения.")
 *                 ),
 *                 @OA\Property(property="parent_id", type="array",
 *                     @OA\Items(type="string", example="Указанная родительская категория не найдена.")
 *                 )
 *             )
 *         )
 *     )
 * )
 */
class ActivityStoreDocs
{

}

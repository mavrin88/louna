<?php

namespace App\Docs;

/**
 * @OA\Info(
 *     title="My API",
 *     version="1.0.0",
 *     description="Документация API"
 * )
 *
 * @OA\Server(
 *      url="/api",
 *      description="API сервер с префиксом /api"
 *  )
 *
 * @OA\SecurityScheme(
 *     securityScheme="api_key",
 *     type="apiKey",
 *     in="header",
 *     name="X-API-KEY"
 * )
 */
class OpenApi
{
    // Класс пустой, только для Swagger аннотаций
}

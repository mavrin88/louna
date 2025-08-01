<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

final class NotFoundResponse extends JsonResponse
{
    /**
     * @param string $message Сообщение, которое будет возвращено клиенту
     * @param int $status HTTP статус (по умолчанию 404)
     */
    protected string $message;

    public function __construct(string $message, int $status = 404)
    {
        parent::__construct([
                'success' => false,
                'error' => $message,
            ], $status);
    }
}

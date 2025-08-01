<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

final class ErrorResponse extends JsonResponse
{
    /**
     * @param string $message Сообщение об ошибке, которое будет возвращено клиенту
     * @param int $status HTTP статус ошибки (по умолчанию 400)
     */
    protected string $message;

    public function __construct(string $message, int $status = 400)
    {
        parent::__construct([
                'success' => false,
                'error' => $message,
            ], $status);
    }
}

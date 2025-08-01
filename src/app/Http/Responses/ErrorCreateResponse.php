<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

final class ErrorCreateResponse extends JsonResponse
{
    /**
     * @param string $message Сообщение об ошибке, которое будет возвращено клиенту
     * @param int $status HTTP статус ошибки (по умолчанию 500)
     */
    protected string $message;

    public function __construct(string $message, int $status = 500)
    {
        parent::__construct([
                'success' => false,
                'error' => $message,
            ], $status);
    }
}

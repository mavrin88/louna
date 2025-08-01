<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

final class SuccessResponse extends JsonResponse
{
    /**
     * @param string $message Сообщение об успехе, которое будет возвращено клиенту
     * @param int $status HTTP статус успеха (по умолчанию 200)
     */
    protected string $message;

    public function __construct(string $message = '', int $status = 200)
    {
        parent::__construct([
            'success' => true,
            'error' => null,
            'message' => $message,
        ], $status);
    }
}

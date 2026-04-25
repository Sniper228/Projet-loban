<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\Response as FunctionType;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;

trait TraitResponse
{

    public function ResponseSuccess(string $message, $data)
    {
        return FunctionType::json(
            [
                "status" => true,
                "message" => $message,
                "data" => $data
            ],
            HttpFoundationResponse::HTTP_CREATED,
        );
    }
    public function ResponseUnauthorize(string $message)
    {
        return FunctionType::json(
            [
                "status" => false,
                "message" => $message,
            ],
            HttpFoundationResponse::HTTP_UNAUTHORIZED,
        );
    }
    public function ResponseERROR(string $message, $reason = "")
    {
        return FunctionType::json(
            [
                "status" => false,
                "message" => $message,
                "reason" => $reason,
            ],
            HttpFoundationResponse::HTTP_BAD_REQUEST,
        );
    }

    public function ResponseServerError(string $message, $reason)
    {
        return FunctionType::json(
            [
                "status" => false,
                "message" => $message,
                "reason" => $reason
            ],
            HttpFoundationResponse::HTTP_INTERNAL_SERVER_ERROR,
        );
    }
    public function ResponseOk(bool $status, string $message, $data, $meta = null)
    {
        return FunctionType::json(
            [
                "status" => $status,
                "message" => $message,
                "data" => $data,
                "meta" => $meta
            ],
            HttpFoundationResponse::HTTP_OK,
        );
    }
    public function ResponseNotFound(bool $status, string $message)
    {
        return FunctionType::json(
            [
                "status" => $status,
                "message" => $message,

            ],
            HttpFoundationResponse::HTTP_NOT_FOUND,
        );
    }
}

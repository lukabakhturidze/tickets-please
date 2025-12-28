<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;

trait ApiResponses{
    protected function success(string $message, mixed $data, int $status=200): JsonResponse{
        return response()->json([
            "message" => $message,
            "data" => $data,
            "status" => $status,
        ], $status);
    }
    protected function error(string $message, int $status): JsonResponse{
        return response()->json([
            "message"=>$message,
            "status"=>$status,
        ], $status);
    }
}

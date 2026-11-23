<?php
namespace App\Traits;

use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

trait ApiResponses{
    protected function success(string $message, mixed $data, int $status=200): JsonResponse{
        return response()->json([
            "message" => $message,
            "data" => $data,
            "status" => $status,
        ], $status);
    }
    protected function error(mixed $message, int $status): JsonResponse{
        return response()->json([
            "message"=>$message,
            "status"=>$status,
        ], $status);
    }
    protected function basicTryCatch(callable $customFunction): mixed{
        try{
            return $customFunction();
        }catch(ModelNotFoundException $error){
            return $this -> error($error -> getMessage(), 404);
        }catch(Exception $error){
            return $this -> error($error -> getMessage(), 500);
        }

    }
}

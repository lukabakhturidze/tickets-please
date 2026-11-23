<?php
namespace App\Services;
class PaginationService {
    public static function generatePerPageNumber(int $default): int{
        return request() -> query('perPage', $default);
    }
}
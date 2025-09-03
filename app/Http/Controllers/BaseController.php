<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\Response;
use App\Traits\ApiResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class BaseController extends Controller
{
    use ApiResponse;
    
        /**
     * Common HTTP status helpers
     */
    protected function unauthorized($message = 'Unauthorized') { return $this->error($message, Response::HTTP_UNAUTHORIZED); }
    protected function forbidden($message = 'Forbidden') { return $this->error($message, Response::HTTP_FORBIDDEN); }
    protected function notFound($message = 'Resource not found') { return $this->error($message, Response::HTTP_NOT_FOUND); }
    protected function validationError($errors, $message = 'Validation failed') { return $this->error($message, Response::HTTP_UNPROCESSABLE_ENTITY, $errors); }
    protected function serverError($message = 'Internal server error') { return $this->error($message, Response::HTTP_INTERNAL_SERVER_ERROR); }
    
    /**
     * Paginated response helper
     */
    protected function paginated(LengthAwarePaginator $paginator, $message = 'Success')
    {
        return $this->successRaw($paginator->toArray(), $message);
    }
}

<?php

namespace App\Exceptions;

use Throwable;
use App\Traits\ResponseCodeTrait;
use Illuminate\Http\JsonResponse;
use App\Utilities\GeneralConstants;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    use ResponseCodeTrait;

    /**
     * A list of exception types that are not reported.
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of inputs that are never flashed for validation exceptions.
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register exception callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // Only log/report exceptions
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $exception)
    {
        // Handle JWT TokenInvalidException
        if ($exception instanceof TokenInvalidException) {
            return $this->errorResponse(
                "Token is invalid",
                GeneralConstants::ERROR_RESP_MESSAGE,
                GeneralConstants::ERROR_CODE,
                "The provided JWT token is invalid",
                401
            );
        }

        // Handle other JWT exceptions (optional)
        if (method_exists($exception, 'getStatusCode') && $exception->getStatusCode() === 401) {
            return $this->errorResponse(
                "Unauthorized",
                GeneralConstants::ERROR_RESP_MESSAGE,
                GeneralConstants::ERROR_CODE,
                $exception->getMessage(),
                401
            );
        }

        // For API requests, return JSON for all exceptions
        if ($request->expectsJson()) {
            return $this->errorResponse(
                $exception->getMessage(),
                GeneralConstants::ERROR_RESP_MESSAGE,
                $exception->getCode() ?: GeneralConstants::ERROR_CODE,
                $exception->getMessage(),
                method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500
            );
        }

        // Fallback for web requests
        return parent::render($request, $exception);
    }

    /**
     * Standardized JSON error response.
     */
    public function errorResponse(
        mixed $error,
        string $respMessage,
        int $respCode,
        ?string $respDescription = null,
        int $httpStatus = 406
    ): JsonResponse {
        return response()->json([
            "resp_code" => $respCode,
            "resp_message" => $respMessage,
            "resp_description" => $respDescription,
            "data" => $error,
            "errors" => null
        ], $httpStatus);
    }
}

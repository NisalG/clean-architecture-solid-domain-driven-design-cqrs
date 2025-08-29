<?php

namespace App\Infrastructure\Presenters\Api;

use App\Infrastructure\Presenters\PresenterInterface;

/**
 * Generic API Response Presenter
 * Handles standardized API response formatting
 * Part of Infrastructure layer - outer layer implementation
 */
final class ResponsePresenter implements PresenterInterface
{
    /**
     * Presents data in a standardized successful API response format.
     *
     * @param mixed $data The data to present
     * @return array The standardized API response
     */
    public function present(mixed $data): array
    {
        return [
            'success' => true,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Presents data in a successful API response format with a custom message.
     *
     * @param mixed $data The data to present
     * @param string $message The success message
     * @return array The standardized success response
     */
    public function presentSuccess(mixed $data, string $message = 'Success'): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Presents an error response with message, optional error details, and error code.
     *
     * @param string $message The error message
     * @param mixed $errors Optional detailed error information
     * @param int $code The HTTP error code (default: 400)
     * @return array The standardized error response
     */
    public function presentError(string $message, mixed $errors = null, int $code = 400): array
    {
        return [
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'error_code' => $code,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Presents a resource creation success response.
     *
     * @param mixed $data The created resource data
     * @param string $message The creation success message
     * @return array The standardized creation response
     */
    public function presentCreated(mixed $data, string $message = 'Resource created successfully'): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Presents a resource not found error response.
     *
     * @param string $message The not found error message
     * @return array The standardized 404 error response
     */
    public function presentNotFound(string $message = 'Resource not found'): array
    {
        return [
            'success' => false,
            'message' => $message,
            'error_code' => 404,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Presents paginated data with pagination metadata.
     *
     * @param mixed $data The paginated data
     * @param int $total The total number of items across all pages
     * @param int $perPage The number of items per page
     * @param int $currentPage The current page number
     * @return array The standardized paginated response with metadata
     */
    public function presentPaginated(mixed $data, int $total, int $perPage, int $currentPage): array
    {
        return [
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $currentPage,
                'last_page' => ceil($total / $perPage),
                'has_more' => $currentPage < ceil($total / $perPage),
            ],
            'timestamp' => now()->toISOString(),
        ];
    }
}

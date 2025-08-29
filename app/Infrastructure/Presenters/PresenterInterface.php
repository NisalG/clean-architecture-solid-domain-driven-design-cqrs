<?php

namespace App\Infrastructure\Presenters;

/**
 * Base presenter interface for Clean Architecture
 * Presenters are part of the Infrastructure layer and handle
 * the formatting of data for specific output formats (API, Web, etc.)
 */
interface PresenterInterface
{
    /**
     * Presents data in a specific output format.
     *
     * @param mixed $data The data to be presented
     * @return array The formatted presentation data
     */
    public function present(mixed $data): array;
}

<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Galat aturan bisnis. httpStatus dipakai controller web maupun API
 * (403 = tidak berhak, 422 = validasi/aturan status gagal).
 */
class WorkflowException extends RuntimeException
{
    public function __construct(
        string $message,
        public int $httpStatus = 422,
        public array $errors = [],
    ) {
        parent::__construct($message, $httpStatus);
    }
}

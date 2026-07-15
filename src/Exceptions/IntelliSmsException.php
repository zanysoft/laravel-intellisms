<?php

declare(strict_types=1);

namespace ZanySoft\LaravelIntelliSms\Exceptions;

use Exception;
use Throwable;

class IntelliSmsException extends Exception
{
    /**
     * The provider response.
     */
    protected array $response = [];

    public function __construct(
        string $message = 'Failed to send SMS.',
        int $code = 0,
        array $response = [],
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);

        $this->response = $response;
    }

    /**
     * Get the provider response.
     */
    public function response(): array
    {
        return $this->response;
    }
}

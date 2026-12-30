<?php

namespace LicenseChain\Exceptions;

/**
 * Base exception for all LicenseChain errors
 */
class LicenseChainException extends \Exception
{
    protected ?string $errorCode = null;
    protected ?int $statusCode = null;
    protected array $details = [];

    public function __construct(
        string $message = 'LicenseChain error occurred',
        ?string $code = null,
        ?int $statusCode = null,
        array $details = []
    ) {
        parent::__construct($message);
        $this->errorCode = $code;
        $this->statusCode = $statusCode;
        $this->details = $details;
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function getDetails(): array
    {
        return $this->details;
    }

    public function toArray(): array
    {
        return [
            'message' => $this->getMessage(),
            'code' => $this->errorCode,
            'status_code' => $this->statusCode,
            'details' => $this->details,
        ];
    }
}

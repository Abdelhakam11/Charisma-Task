<?php
namespace Cartesian\Domain\Exception;

use Exception;

class InvalidInputException extends Exception
{
    public function __construct(string $message = 'Input arrays cannot be empty.', int $code = 403, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

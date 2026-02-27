<?php

namespace Alouspike\CmiPayment\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

class InvalidHashException extends HttpException
{
    public function __construct(string $message = 'Invalid CMI hash signature.')
    {
        parent::__construct(403, $message);
    }
}

<?php

namespace Alouspike\CmiPayment\Exceptions;

class InvalidConfigurationException extends CmiException
{
    public function __construct(string $message = 'Invalid CMI configuration. Please check your .env file.')
    {
        parent::__construct($message, 500);
    }
}

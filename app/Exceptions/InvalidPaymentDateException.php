<?php

namespace App\Exceptions;

use Exception;

class InvalidPaymentDateException extends Exception
{
    protected $message = 'Payment date cannot be earlier than invoice date.';
    
    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}

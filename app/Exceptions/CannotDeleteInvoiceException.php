<?php

namespace App\Exceptions;

use Exception;

class CannotDeleteInvoiceException extends Exception
{
    protected $message = 'Cannot delete invoice that has payments.';
    
    public function __construct(string $message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}

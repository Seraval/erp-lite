<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    protected $message = 'Insufficient stock available for this operation.';
    
    public function __construct(string $productName = null, int $required = null, int $available = null)
    {
        if ($productName) {
            $this->message = "Insufficient stock for product '{$productName}'. Required: {$required}, Available: {$available}";
        }
        
        parent::__construct($this->message);
    }
}

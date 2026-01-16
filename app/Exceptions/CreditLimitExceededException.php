<?php

namespace App\Exceptions;

use Exception;

class CreditLimitExceededException extends Exception
{
    protected $message = 'Customer credit limit exceeded.';
    
    public function __construct(string $customerName = null, float $creditLimit = null, float $currentBalance = null)
    {
        if ($customerName) {
            $this->message = "Credit limit exceeded for customer '{$customerName}'. Limit: {$creditLimit}, Current Balance: {$currentBalance}";
        }
        
        parent::__construct($this->message);
    }
}

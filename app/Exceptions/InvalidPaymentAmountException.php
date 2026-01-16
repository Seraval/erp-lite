<?php

namespace App\Exceptions;

use Exception;

class InvalidPaymentAmountException extends Exception
{
    protected $message = 'Payment amount exceeds invoice balance.';
    
    public function __construct(float $paymentAmount = null, float $invoiceBalance = null)
    {
        if ($paymentAmount && $invoiceBalance) {
            $this->message = "Payment amount ({$paymentAmount}) exceeds invoice balance ({$invoiceBalance}).";
        }
        
        parent::__construct($this->message);
    }
}

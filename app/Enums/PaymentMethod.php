<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case CHECK = 'check';
    case BANK_TRANSFER = 'bank_transfer';

    public function label(): string
    {
        return match($this) {
            self::CASH => 'Cash',
            self::CHECK => 'Check',
            self::BANK_TRANSFER => 'Bank Transfer',
        };
    }
}

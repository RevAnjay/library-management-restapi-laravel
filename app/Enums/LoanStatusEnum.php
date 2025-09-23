<?php

namespace App\Enums;

enum LoanStatusEnum
{
    case BORROWED = 'borrowed';
    case RETURNED = 'returned';
    case OVERDUE = 'overdue';

    public static function values()
    {
        return array_column(self::cases(), 'value');
    }
}

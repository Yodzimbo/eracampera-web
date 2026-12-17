<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Do kogo idzie mail o zapytaniu.
 */
enum InquiryRecipient: string
{
    case Company = 'company';
    case Customer = 'customer';
}

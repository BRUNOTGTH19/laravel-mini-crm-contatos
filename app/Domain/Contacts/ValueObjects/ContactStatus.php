<?php

namespace App\Domain\Contacts\ValueObjects;

enum ContactStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case ACTIVE = 'active';
    case FAILED = 'failed';
}

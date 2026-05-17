<?php

namespace App\Domain\Contacts\ValueObjects;

class Email
{
    public function __construct(private string $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email');
        }
        $this->value = strtolower(trim($value));
    }

    public function isCorporate(): bool
    {
        $freeDomains = ['gmail.com', 'hotmail.com', 'yahoo.com', 'outlook.com', 'live.com'];
        $domain = substr(strrchr($this->value, "@"), 1);
        return !in_array($domain, $freeDomains);
    }

    public function isBrazilian(): bool
    {
        return str_ends_with($this->value, '.br');
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}

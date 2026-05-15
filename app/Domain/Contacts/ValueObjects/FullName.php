<?php

namespace App\Domain\Contacts\ValueObjects;

class FullName
{
    public function __construct(private string $value)
    {
        if (empty(trim($value))) {
            throw new \InvalidArgumentException('Name cannot be empty');
        }
        $this->value = trim($value);
    }

    public function isFullName(): bool
    {
        return count(explode(' ', $this->value)) > 1;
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

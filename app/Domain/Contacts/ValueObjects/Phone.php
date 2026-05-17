<?php

namespace App\Domain\Contacts\ValueObjects;

class Phone
{
    public function __construct(private string $value)
    {
        $this->value = preg_replace('/[^0-9]/', '', $value);
        if (strlen($this->value) < 10) {
            throw new \InvalidArgumentException('Phone must have at least 10 digits');
        }
    }

    public function getDdd(): int
    {
        return (int) substr($this->value, 0, 2);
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

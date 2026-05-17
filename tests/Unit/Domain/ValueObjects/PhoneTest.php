<?php

namespace Tests\Unit\Domain\ValueObjects;

use App\Domain\Contacts\ValueObjects\Phone;
use Tests\TestCase;

class PhoneTest extends TestCase
{
    public function test_telefone_invalido_lanca_excecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Phone('123');
    }

    public function test_remove_caracteres_nao_numericos(): void
    {
        $phone = new Phone('(11) 98765-4321');
        $this->assertEquals('11987654321', $phone->value());
    }

    public function test_ddd_sp(): void
    {
        $phone = new Phone('11987654321');
        $this->assertEquals(11, $phone->getDdd());
    }

    public function test_ddd_outro_estado(): void
    {
        $phone = new Phone('21987654321');
        $this->assertEquals(21, $phone->getDdd());
    }
}

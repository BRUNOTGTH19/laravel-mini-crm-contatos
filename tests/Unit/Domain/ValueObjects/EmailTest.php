<?php

namespace Tests\Unit\Domain\ValueObjects;

use App\Domain\Contacts\ValueObjects\Email;
use Tests\TestCase;

class EmailTest extends TestCase
{
    public function test_email_invalido_lanca_excecao(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Email('nao-e-um-email');
    }

    public function test_email_corporativo(): void
    {
        $email = new Email('bruno@empresa.com.br');
        $this->assertTrue($email->isCorporate());
    }

    public function test_email_gmail_nao_e_corporativo(): void
    {
        $email = new Email('bruno@gmail.com');
        $this->assertFalse($email->isCorporate());
    }

    public function test_email_brasileiro(): void
    {
        $email = new Email('bruno@empresa.com.br');
        $this->assertTrue($email->isBrazilian());
    }

    public function test_email_nao_brasileiro(): void
    {
        $email = new Email('bruno@empresa.com');
        $this->assertFalse($email->isBrazilian());
    }
}

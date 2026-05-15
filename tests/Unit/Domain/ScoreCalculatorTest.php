<?php

namespace Tests\Unit\Domain;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Services\ScoreCalculator;
use App\Domain\Contacts\Services\Strategies\BrazilianEmailScore;
use App\Domain\Contacts\Services\Strategies\CorporateEmailScore;
use App\Domain\Contacts\Services\Strategies\FullNameScore;
use App\Domain\Contacts\Services\Strategies\PhoneRegionScore;
use App\Domain\Contacts\ValueObjects\ContactStatus;
use App\Domain\Contacts\ValueObjects\Email;
use App\Domain\Contacts\ValueObjects\FullName;
use App\Domain\Contacts\ValueObjects\Phone;
use Tests\TestCase;

class ScoreCalculatorTest extends TestCase
{
    private function makeContact(
        string $name = 'Bruno Silva',
        string $email = 'bruno@empresa.com.br',
        string $phone = '11987654321',
    ): Contact {
        return new Contact(
            id: null,
            name: new FullName($name),
            email: new Email($email),
            phone: new Phone($phone),
        );
    }

    private function makeCalculator(): ScoreCalculator
    {
        $calculator = new ScoreCalculator();
        $calculator->addStrategy(new CorporateEmailScore());
        $calculator->addStrategy(new BrazilianEmailScore());
        $calculator->addStrategy(new FullNameScore());
        $calculator->addStrategy(new PhoneRegionScore());
        return $calculator;
    }

    public function test_score_completo_para_contato_corporativo_sp(): void
    {
        $contact = $this->makeContact(
            name: 'Bruno Silva',
            email: 'bruno@empresa.com.br',
            phone: '11987654321',
        );

        $score = $this->makeCalculator()->calculate($contact);

        $this->assertEquals(60, $score); // +20 +10 +10 +20
    }

    public function test_email_gmail_nao_pontua_corporativo(): void
    {
        $contact = $this->makeContact(email: 'bruno@gmail.com');
        $calculator = new ScoreCalculator();
        $calculator->addStrategy(new CorporateEmailScore());

        $this->assertEquals(0, $calculator->calculate($contact));
    }

    public function test_email_com_br_pontua(): void
    {
        $contact = $this->makeContact(email: 'bruno@empresa.com.br');
        $calculator = new ScoreCalculator();
        $calculator->addStrategy(new BrazilianEmailScore());

        $this->assertEquals(10, $calculator->calculate($contact));
    }

    public function test_nome_simples_nao_pontua(): void
    {
        $contact = $this->makeContact(name: 'Bruno');
        $calculator = new ScoreCalculator();
        $calculator->addStrategy(new FullNameScore());

        $this->assertEquals(0, $calculator->calculate($contact));
    }

    public function test_nome_completo_pontua(): void
    {
        $contact = $this->makeContact(name: 'Bruno Silva');
        $calculator = new ScoreCalculator();
        $calculator->addStrategy(new FullNameScore());

        $this->assertEquals(10, $calculator->calculate($contact));
    }

    public function test_ddd_sp_pontua_20(): void
    {
        $contact = $this->makeContact(phone: '11987654321');
        $calculator = new ScoreCalculator();
        $calculator->addStrategy(new PhoneRegionScore());

        $this->assertEquals(20, $calculator->calculate($contact));
    }

    public function test_ddd_outro_estado_pontua_10(): void
    {
        $contact = $this->makeContact(phone: '21987654321');
        $calculator = new ScoreCalculator();
        $calculator->addStrategy(new PhoneRegionScore());

        $this->assertEquals(10, $calculator->calculate($contact));
    }
}

<?php

namespace App\Domain\Contacts\Entities;

use App\Domain\Contacts\ValueObjects\Email;
use App\Domain\Contacts\ValueObjects\Phone;
use App\Domain\Contacts\ValueObjects\FullName;
use App\Domain\Contacts\ValueObjects\ContactStatus;

class Contact
{
    public function __construct(
        private ?int $id,
        private FullName $name,
        private Email $email,
        private Phone $phone,
        private int $score = 0,
        private ContactStatus $status = ContactStatus::PENDING,
        private ?\DateTimeImmutable $processedAt = null,
        private ?\DateTimeImmutable $createdAt = null,
        private ?\DateTimeImmutable $updatedAt = null,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getName(): FullName { return $this->name; }
    public function getEmail(): Email { return $this->email; }
    public function getPhone(): Phone { return $this->phone; }
    public function getScore(): int { return $this->score; }
    public function getStatus(): ContactStatus { return $this->status; }
    public function getProcessedAt(): ?\DateTimeImmutable { return $this->processedAt; }
    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }

    public function setName(FullName $name): void { $this->name = $name; }
    public function setEmail(Email $email): void { $this->email = $email; }
    public function setPhone(Phone $phone): void { $this->phone = $phone; }

    public function updateScore(int $newScore, ContactStatus $newStatus): void
    {
        $this->score = $newScore;
        $this->status = $newStatus;
        $this->processedAt = new \DateTimeImmutable();
    }

    public function toArray(): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name->value(),
            'email'        => $this->email->value(),
            'phone'        => $this->phone->value(),
            'score'        => $this->score,
            'status'       => $this->status->value,
            'processed_at' => $this->processedAt?->format('Y-m-d H:i:s'),
            'created_at'   => $this->createdAt?->format('Y-m-d H:i:s'),
            'updated_at'   => $this->updatedAt?->format('Y-m-d H:i:s'),
        ];
    }
}

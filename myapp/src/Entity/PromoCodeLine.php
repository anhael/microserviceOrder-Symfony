<?php

namespace App\Entity;

use App\Repository\PromoCodeLineRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PromoCodeLineRepository::class)]
#[ORM\Table(name: 'promo_code_line')]
class PromoCodeLine
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $ticketTypeId = null;

    #[ORM\Column]
    private ?float $amount = null;

    #[ORM\Column]
    private ?float $percentage = null;

    #[ORM\Column]
    private ?bool $perTicket = null;

    #[ORM\ManyToOne(inversedBy: 'promoCodeLines')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PromoCode $promocodes = null;

    #[ORM\Column(nullable: true)]
    private ?float $maxThreshold = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTicketTypeId(): ?int
    {
        return $this->ticketTypeId;
    }

    public function setTicketTypeId(int $ticketTypeId): self
    {
        $this->ticketTypeId = $ticketTypeId;

        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): self
    {
        $this->amount = $amount;

        return $this;
    }

    public function getPercentage(): ?float
    {
        return $this->percentage;
    }

    public function setPercentage(float $percentage): self
    {
        $this->percentage = $percentage;

        return $this;
    }

    public function isPerTicket(): ?bool
    {
        return $this->perTicket;
    }

    public function setPerTicket(bool $perTicket): self
    {
        $this->perTicket = $perTicket;

        return $this;
    }

    public function getPromocodes(): ?PromoCode
    {
        return $this->promocodes;
    }

    public function setPromocodes(?PromoCode $promocodes): self
    {
        $this->promocodes = $promocodes;

        return $this;
    }

    public function getMaxThreshold(): ?float
    {
        return $this->maxThreshold;
    }

    public function setMaxThreshold(?float $maxThreshold): static
    {
        $this->maxThreshold = $maxThreshold;

        return $this;
    }
}

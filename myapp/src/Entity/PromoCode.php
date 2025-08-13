<?php

namespace App\Entity;

use App\Repository\PromoCodeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PromoCodeRepository::class)]
class PromoCode
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column(length: 255)]
    private ?string $mode = null;

    #[ORM\Column(nullable: true)]
    private ?float $amountFixed = null;

    #[ORM\Column(nullable: true)]
    private ?int $count = null;

    #[ORM\Column(nullable: true)]
    private ?int $maxUsage = null;

    #[ORM\Column(nullable: true)]
    private ?float $percentage = null;

    #[ORM\Column(nullable: true)]
    private ?float $maxThreshold = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $validityDateFrom = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $validityDateTo = null;

    #[ORM\Column]
    private ?bool $active = null;

    #[ORM\Column(nullable: true)]
    private ?float $minAmount = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $createDate = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $writeDate = null;

    #[ORM\Column]
    private ?int $createUid = null;

    #[ORM\Column(nullable: true)]
    private ?int $writeUid = null;

    #[ORM\Column]
    private ?bool $perTicket = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getMode(): ?string
    {
        return $this->mode;
    }

    public function setMode(string $mode): static
    {
        $this->mode = $mode;

        return $this;
    }

    public function getAmountFixed(): ?float
    {
        return $this->amountFixed;
    }

    public function setAmountFixed(?float $amountFixed): static
    {
        $this->amountFixed = $amountFixed;

        return $this;
    }

    public function getCount(): ?int
    {
        return $this->count;
    }

    public function setCount(?int $count): static
    {
        $this->count = $count;

        return $this;
    }

    public function getMaxUsage(): ?int
    {
        return $this->maxUsage;
    }

    public function setMaxUsage(?int $maxUsage): static
    {
        $this->maxUsage = $maxUsage;

        return $this;
    }

    public function getPercentage(): ?float
    {
        return $this->percentage;
    }

    public function setPercentage(?float $percentage): static
    {
        $this->percentage = $percentage;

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

    public function getValidityDateFrom(): ?\DateTimeInterface
    {
        return $this->validityDateFrom;
    }

    public function setValidityDateFrom(\DateTimeInterface $validityDateFrom): static
    {
        $this->validityDateFrom = $validityDateFrom;

        return $this;
    }

    public function getValidityDateTo(): ?\DateTimeInterface
    {
        return $this->validityDateTo;
    }

    public function setValidityDateTo(\DateTimeInterface $validityDateTo): static
    {
        $this->validityDateTo = $validityDateTo;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        return $this;
    }

    public function getMinAmount(): ?float
    {
        return $this->minAmount;
    }

    public function setMinAmount(?float $minAmount): static
    {
        $this->minAmount = $minAmount;

        return $this;
    }

    public function getCreateDate(): ?\DateTimeInterface
    {
        return $this->createDate;
    }

    public function setCreateDate(?\DateTimeInterface $createDate): static
    {
        $this->createDate = $createDate;

        return $this;
    }

    public function getWriteDate(): ?\DateTimeInterface
    {
        return $this->writeDate;
    }

    public function setWriteDate(?\DateTimeInterface $writeDate): static
    {
        $this->writeDate = $writeDate;

        return $this;
    }

    public function getCreateUid(): ?int
    {
        return $this->createUid;
    }

    public function setCreateUid(int $createUid): static
    {
        $this->createUid = $createUid;

        return $this;
    }

    public function getWriteUid(): ?int
    {
        return $this->writeUid;
    }

    public function setWriteUid(?int $writeUid): static
    {
        $this->writeUid = $writeUid;

        return $this;
    }

    public function isPerTicket(): ?bool
    {
        return $this->perTicket;
    }

    public function setPerTicket(bool $perTicket): static
    {
        $this->perTicket = $perTicket;

        return $this;
    }
}



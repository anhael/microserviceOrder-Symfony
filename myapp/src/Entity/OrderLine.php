<?php

namespace App\Entity;

use App\Repository\OrderLineRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderLineRepository::class)]
class OrderLine
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createDate = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $writeDate = null;

    #[ORM\Column(nullable: true)]
    private ?int $createUid = null;

    #[ORM\Column(nullable: true)]
    private ?int $writeUid = null;

    #[ORM\Column(nullable: true)]
    private ?int $eventId = null;

    #[ORM\Column(nullable: true)]
    private ?int $ticketTypeId = null;

    #[ORM\Column]
    private ?int $qty = null;

    #[ORM\Column]
    private ?float $priceUnit = null;

    #[ORM\Column(nullable: true)]
    private ?float $priceReduce = null;

    #[ORM\Column]
    private ?float $priceSubtotal = null;

    #[ORM\Column]
    private ?float $discount = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $section = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $place = null;

    #[ORM\Column]
    private ?bool $isAdmission = null;

    #[ORM\ManyToOne(inversedBy: 'orderLines')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Orders $orders = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreateDate(): ?\DateTimeInterface
    {
        return $this->createDate;
    }

    public function setCreateDate(\DateTimeInterface $createDate): self
    {
        $this->createDate = $createDate;

        return $this;
    }

    public function getWriteDate(): ?\DateTimeInterface
    {
        return $this->writeDate;
    }

    public function setWriteDate(?\DateTimeInterface $writeDate): self
    {
        $this->writeDate = $writeDate;

        return $this;
    }

    public function getCreateUid(): ?int
    {
        return $this->createUid;
    }

    public function setCreateUid(int $createUid): self
    {
        $this->createUid = $createUid;

        return $this;
    }

    public function getWriteUid(): ?int
    {
        return $this->writeUid;
    }

    public function setWriteUid(?int $writeUid): self
    {
        $this->writeUid = $writeUid;

        return $this;
    }

    public function getEventId(): ?int
    {
        return $this->eventId;
    }

    public function setEventId(int $eventId): self
    {
        $this->eventId = $eventId;

        return $this;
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

    public function getQty(): ?int
    {
        return $this->qty;
    }

    public function setQty(int $qty): self
    {
        $this->qty = $qty;

        return $this;
    }

    public function getPriceUnit(): ?float
    {
        return $this->priceUnit;
    }

    public function setPriceUnit(float $priceUnit): self
    {
        $this->priceUnit = $priceUnit;

        return $this;
    }

    public function getPriceReduce(): ?float
    {
        return $this->priceReduce;
    }

    public function setPriceReduce(?float $priceReduce): self
    {
        $this->priceReduce = $priceReduce;

        return $this;
    }

    public function getPriceSubtotal(): ?float
    {
        return $this->priceSubtotal;
    }

    public function setPriceSubtotal(float $priceSubtotal): self
    {
        $this->priceSubtotal = $priceSubtotal;

        return $this;
    }

    public function getDiscount(): ?float
    {
        return $this->discount;
    }

    public function setDiscount(float $discount): self
    {
        $this->discount = $discount;

        return $this;
    }

    public function getSection(): ?string
    {
        return $this->section;
    }

    public function setSection(?string $section): self
    {
        $this->section = $section;

        return $this;
    }

    public function getPlace(): ?string
    {
        return $this->place;
    }

    public function setPlace(?string $place): self
    {
        $this->place = $place;

        return $this;
    }

    public function isIsAdmission(): ?bool
    {
        return $this->isAdmission;
    }

    public function setIsAdmission(bool $isAdmission): self
    {
        $this->isAdmission = $isAdmission;

        return $this;
    }

    public function getOrders(): ?Orders
    {
        return $this->orders;
    }

    public function setOrders(?Orders $orders): self
    {
        $this->orders = $orders;

        return $this;
    }
}

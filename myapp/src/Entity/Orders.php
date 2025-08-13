<?php

namespace App\Entity;

use App\Repository\OrdersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Uid\Uuid;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrdersRepository::class)]
class Orders
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?int $partnerId = null;

    #[ORM\Column(length: 255)]
    private ?string $state = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateOrder = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createDate = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $writeDate = null;

    #[ORM\Column]
    private ?int $createUid = null;

    #[ORM\Column]
    private ?int $writeUid = null;

    #[ORM\Column]
    private ?float $amountTotal = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $note = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    private ?PromoCode $promoCodeId = null;

    #[ORM\Column(length: 100)]
    private ?string $source = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $buyerName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $buyerEmail = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $buyerPhone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $randomCodeOrder = null;

    public function __construct()
    {
        $this->randomCodeOrder = Uuid::v4()->toRfc4122();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getPartnerId(): ?int
    {
        return $this->partnerId;
    }

    public function setPartnerId(int $partnerId): self
    {
        $this->partnerId = $partnerId;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(string $state): self
    {
        $this->state = $state;

        return $this;
    }

    public function getDateOrder(): ?\DateTimeInterface
    {
        return $this->dateOrder;
    }

    public function setDateOrder(\DateTimeInterface $dateOrder): self
    {
        $this->dateOrder = $dateOrder;

        return $this;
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

    public function setWriteDate(\DateTimeInterface $writeDate): self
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

    public function setWriteUid(int $writeUid): self
    {
        $this->writeUid = $writeUid;

        return $this;
    }

    public function getAmountTotal(): ?float
    {
        return $this->amountTotal;
    }

    public function setAmountTotal(float $amountTotal): self
    {
        $this->amountTotal = $amountTotal;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): self
    {
        $this->note = $note;

        return $this;
    }

    public function getPromoCodeId(): ?PromoCode
    {
        return $this->promoCodeId;
    }

    public function setPromoCodeId(?PromoCode $promoCodeId): self
    {
        $this->promoCodeId = $promoCodeId;

        return $this;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(string $source): static
    {
        $this->source = $source;

        return $this;
    }

    public function getBuyerName(): ?string
    {
        return $this->buyerName;
    }

    public function setBuyerName(?string $buyerName): static
    {
        $this->buyerName = $buyerName;

        return $this;
    }

    public function getBuyerEmail(): ?string
    {
        return $this->buyerEmail;
    }

    public function setBuyerEmail(?string $buyerEmail): static
    {
        $this->buyerEmail = $buyerEmail;

        return $this;
    }

    public function getBuyerPhone(): ?string
    {
        return $this->buyerPhone;
    }

    public function setBuyerPhone(?string $buyerPhone): static
    {
        $this->buyerPhone = $buyerPhone;

        return $this;
    }

    public function getRandomCodeOrder(): ?string
    {
        return $this->randomCodeOrder;
    }

    public function setRandomCodeOrder(?string $randomCodeOrder): static
    {
        $this->randomCodeOrder = $randomCodeOrder;

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\PromoCodeEventRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PromoCodeEventRepository::class)]
#[ORM\Table(name: 'promo_code_event')]
class PromoCodeEvent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToMany(targetEntity: PromoCode::class)]
    private Collection $promocodeId;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $createDate = null;

    #[ORM\Column(nullable: true)]
    private ?int $eventId = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $writeDate = null;

    public function __construct()
    {
        $this->promocodeId = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, PromoCode>
     */
    public function getPromocodeId(): Collection
    {
        return $this->promocodeId;
    }

    public function addPromocodeId(PromoCode $promocodeId): static
    {
        if (!$this->promocodeId->contains($promocodeId)) {
            $this->promocodeId->add($promocodeId);
        }

        return $this;
    }

    public function removePromocodeId(PromoCode $promocodeId): static
    {
        $this->promocodeId->removeElement($promocodeId);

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

    public function getEventId(): ?int
    {
        return $this->eventId;
    }

    public function setEventId(?int $eventId): static
    {
        $this->eventId = $eventId;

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
}

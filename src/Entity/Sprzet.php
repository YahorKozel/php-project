<?php

namespace App\Entity;

use App\Enum\Stat;
use App\Repository\SprzetRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: SprzetRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['ser'], message: 'Taki numer seryjny już istnieje w bazie.')]
class Sprzet
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3)]
    private ?string $naz = null;

    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank]
    private ?string $ser = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\PositiveOrZero]
    private ?string $cen = null;

    #[ORM\Column(enumType: Stat::class)]
    private ?Stat $stat = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Kat $kat = null;

    #[ORM\ManyToOne]
    private ?Lok $lok = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function updateTimestamp(): void
    {
        $this->updatedAt = new \DateTime();
    }

    public function getId(): ?int { return $this->id; }
    
    public function getNaz(): ?string { return $this->naz; }
    public function setNaz(string $v): static { $this->naz = $v; return $this; }
    
    public function getSer(): ?string { return $this->ser; }
    public function setSer(string $v): static { $this->ser = $v; return $this; }
    
    public function getCen(): ?float { return $this->cen === null ? null : (float) $this->cen; }
    public function setCen($v): static { $this->cen = $v; return $this; }
    
    public function getStat(): ?Stat { return $this->stat; }
    public function setStat(Stat $v): static { $this->stat = $v; return $this; }
    
    public function getKat(): ?Kat { return $this->kat; }
    public function setKat(?Kat $v): static { $this->kat = $v; return $this; }
    
    public function getLok(): ?Lok { return $this->lok; }
    public function setLok(?Lok $v): static { $this->lok = $v; return $this; }
    
    public function getUpdatedAt(): ?\DateTimeInterface { return $this->updatedAt; }
}
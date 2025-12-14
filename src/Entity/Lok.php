<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Lok
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $naz = null;

    public function __toString(): string { return $this->naz ?? ''; }
    
    public function getId(): ?int { return $this->id; }
    public function getNaz(): ?string { return $this->naz; }
    public function setNaz(string $naz): static { $this->naz = $naz; return $this; }
}
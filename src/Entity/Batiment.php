<?php

namespace App\Entity;

use App\Repository\BatimentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BatimentRepository::class)]
class Batiment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 255)]
    private ?string $nom = null;
    #[ORM\Column]
    private ?int $nbetage = null;
    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateconstruction = null;
    #[ORM\Column(length: 255)]
    private ?string $disponible = null;

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getnom(): ?string
    {
        return $this->nom;
    }
    public function setnom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }
    public function getnbetage(): ?int
    {
        return $this->nbetage;
    }
    public function setnbetage(int $nbetage):static{
        $this->nbetage = $nbetage;

        return $this;
    }
    public function getdateconstruction(): ?\DateTimeInterface
    {
        return $this->dateconstruction;
    }
    public function setdateconstruction(\DateTimeInterface $dateconstruction): static{
        $this->dateconstruction = $dateconstruction;

        return $this;
    }
    public function getdisponible(): ?string
    {
        return $this->disponible;
    }
    public function setdisponible(string $disponible): static{
        $this->disponible = $disponible;

        return $this;
    }

}

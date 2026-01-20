<?php

namespace App\Entity;

use App\Repository\PizzasRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PizzasRepository::class)]
class Pizzas
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $secret_ingredient = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getSecretIngredient(): ?string
    {
        return $this->secret_ingredient;
    }

    public function setSecretIngredient(string $secret_ingredient): static
    {
        $this->secret_ingredient = $secret_ingredient;

        return $this;
    }
}

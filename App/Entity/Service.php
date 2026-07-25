<?php

namespace App\Entity;

class Service
{
    protected ?int $id = null;
    protected string $nom = '';
    protected string $description = '';
    protected int $duree_minutes = 30;
    protected float $prix = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getDureeMinutes(): int
    {
        return $this->duree_minutes;
    }

    public function setDureeMinutes(int $duree_minutes): self
    {
        $this->duree_minutes = $duree_minutes;
        return $this;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): self
    {
        $this->prix = $prix;
        return $this;
    }
}

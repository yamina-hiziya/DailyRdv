<?php

namespace App\Entity;

class RendezVous
{
    protected ?int $id = null;
    protected string $client_nom = '';
    protected string $client_email = '';
    protected int $service_id = 0;
    protected string $date_heure = '';
    protected string $statut = 'confirme';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getClientNom(): string
    {
        return $this->client_nom;
    }

    public function setClientNom(string $client_nom): self
    {
        $this->client_nom = $client_nom;
        return $this;
    }

    public function getClientEmail(): string
    {
        return $this->client_email;
    }

    public function setClientEmail(string $client_email): self
    {
        $this->client_email = $client_email;
        return $this;
    }

    public function getServiceId(): int
    {
        return $this->service_id;
    }

    public function setServiceId(int $service_id): self
    {
        $this->service_id = $service_id;
        return $this;
    }

    public function getDateHeure(): string
    {
        return $this->date_heure;
    }

    public function setDateHeure(string $date_heure): self
    {
        $this->date_heure = $date_heure;
        return $this;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }
}

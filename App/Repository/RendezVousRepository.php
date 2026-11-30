<?php

namespace App\Repository;

use App\Entity\RendezVous;
use App\Db\Mysql;
use App\Tools\StringTools;

class RendezVousRepository
{
    public function findAll(): array
    {
        $pdo = Mysql::getInstance()->getPDO();
        $query = $pdo->query('SELECT * FROM rendezvous ORDER BY date_heure ASC');
        $rows = $query->fetchAll(\PDO::FETCH_ASSOC);

        $rendezvous = [];
        foreach ($rows as $row) {
            $rendezvous[] = $this->mapToEntity($row);
        }
        return $rendezvous;
    }

    public function findOneById(int $id): ?RendezVous
    {
        $pdo = Mysql::getInstance()->getPDO();
        $query = $pdo->prepare('SELECT * FROM rendezvous WHERE id = :id');
        $query->bindValue(':id', $id, \PDO::PARAM_INT);
        $query->execute();
        $row = $query->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }
        return $this->mapToEntity($row);
    }

    /**
     * Vérifie si un créneau chevauche un rendez-vous existant (non annulé)
     * deux rendez-vous se chevauchent si l'un commence avant la fin de l'autre
     * et se termine après le début de l'autre
     */
    public function isCreneauPris(string $debut, string $fin): bool
    {
        $pdo = Mysql::getInstance()->getPDO();
        $query = $pdo->prepare(
            "SELECT COUNT(*)
             FROM rendezvous r
             INNER JOIN service s ON s.id = r.service_id
             WHERE r.statut <> 'annule'
               AND r.date_heure < :fin
               AND DATE_ADD(r.date_heure, INTERVAL s.duree_minutes MINUTE) > :debut"
        );
        $query->bindValue(':debut', $debut);
        $query->bindValue(':fin', $fin);
        $query->execute();

        return (int) $query->fetchColumn() > 0;
    }

    public function create(RendezVous $rendezvous): RendezVous
    {
        $pdo = Mysql::getInstance()->getPDO();
        $query = $pdo->prepare(
            'INSERT INTO rendezvous (client_nom, client_email, service_id, date_heure, statut)
             VALUES (:client_nom, :client_email, :service_id, :date_heure, :statut)'
        );
        $query->bindValue(':client_nom', $rendezvous->getClientNom());
        $query->bindValue(':client_email', $rendezvous->getClientEmail());
        $query->bindValue(':service_id', $rendezvous->getServiceId(), \PDO::PARAM_INT);
        $query->bindValue(':date_heure', $rendezvous->getDateHeure());
        $query->bindValue(':statut', $rendezvous->getStatut());
        $query->execute();

        $rendezvous->setId((int) $pdo->lastInsertId());
        return $rendezvous;
    }

    public function annuler(int $id): void
    {
        $pdo = Mysql::getInstance()->getPDO();
        $query = $pdo->prepare('UPDATE rendezvous SET statut = "annule" WHERE id = :id');
        $query->bindValue(':id', $id, \PDO::PARAM_INT);
        $query->execute();
    }

    private function mapToEntity(array $row): RendezVous
    {
        $rendezvous = new RendezVous();
        foreach ($row as $key => $value) {
            $rendezvous->{"set" . StringTools::toPascalCase($key)}($value);
        }
        return $rendezvous;
    }
}

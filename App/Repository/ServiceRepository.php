<?php

namespace App\Repository;

use App\Entity\Service;
use App\Db\Mysql;
use App\Tools\StringTools;

class ServiceRepository
{
    public function findAll(): array
    {
        $pdo = Mysql::getInstance()->getPDO();
        $query = $pdo->query('SELECT * FROM service ORDER BY nom ASC');
        $rows = $query->fetchAll(\PDO::FETCH_ASSOC);

        $services = [];
        foreach ($rows as $row) {
            $services[] = $this->mapToEntity($row);
        }
        return $services;
    }

    public function findOneById(int $id): ?Service
    {
        $pdo = Mysql::getInstance()->getPDO();
        $query = $pdo->prepare('SELECT * FROM service WHERE id = :id');
        $query->bindValue(':id', $id, \PDO::PARAM_INT);
        $query->execute();
        $row = $query->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }
        return $this->mapToEntity($row);
    }

    private function mapToEntity(array $row): Service
    {
        $service = new Service();
        foreach ($row as $key => $value) {
            $service->{"set" . StringTools::toPascalCase($key)}($value);
        }
        return $service;
    }
}

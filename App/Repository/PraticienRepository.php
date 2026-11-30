<?php

namespace App\Repository;

use App\Entity\Praticien;
use App\Db\Mysql;
use App\Tools\StringTools;

class PraticienRepository
{
    // on cherche le praticien par son email (pour la connexion)
    public function findOneByEmail(string $email): ?Praticien
    {
        $pdo = Mysql::getInstance()->getPDO();
        $query = $pdo->prepare('SELECT * FROM praticien WHERE email = :email');
        $query->bindValue(':email', $email);
        $query->execute();
        $row = $query->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $praticien = new Praticien();
        foreach ($row as $key => $value) {
            $praticien->{"set" . StringTools::toPascalCase($key)}($value);
        }
        return $praticien;
    }
}

<?php

namespace App\Tools;

class Security
{
    // renvoie le jeton CSRF de la session (on le crée s'il n'existe pas encore)
    public static function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // on vérifie que le jeton envoyé par le formulaire est le même que celui de la session
    public static function checkCsrfToken(?string $token): bool
    {
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        // comparaison en temps constant
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    // le praticien est-il connecté ?
    public static function isLogged(): bool
    {
        return isset($_SESSION['praticien']);
    }
}

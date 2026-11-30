<?php

namespace App\Controller;

use App\Repository\PraticienRepository;
use App\Tools\Security;

class AuthController extends Controller
{
    public function route(): void
    {
        try {
            switch ($_GET['action'] ?? 'login') {
                case 'login':
                    $this->login();
                    break;
                case 'logout':
                    $this->logout();
                    break;
                default:
                    throw new \Exception("Cette action n'existe pas");
            }
        } catch (\Exception $e) {
            $this->render('errors/default', [
                'error' => $this->errorMessage($e)
            ]);
        }
    }

    protected function login(): void
    {
        // déjà connecté : on va directement au planning
        if (Security::isLogged()) {
            header('Location: ' . BASE_URL . '?controller=rdv&action=liste');
            exit;
        }

        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!Security::checkCsrfToken($_POST['csrf_token'] ?? null)) {
                $erreur = 'Le formulaire a expiré, merci de réessayer.';
            } else {
                $repository = new PraticienRepository();
                $praticien = $repository->findOneByEmail($email);

                if ($praticien && password_verify($password, $praticien->getPassword())) {
                    // on change l'id de session à la connexion (contre le vol de session)
                    session_regenerate_id(true);
                    $_SESSION['praticien'] = [
                        'id' => $praticien->getId(),
                        'nom' => $praticien->getNom(),
                    ];
                    header('Location: ' . BASE_URL . '?controller=rdv&action=liste');
                    exit;
                }
                // même message si l'email n'existe pas ou si le mot de passe est faux
                $erreur = 'Email ou mot de passe incorrect.';
            }
        }

        $this->render('auth/login', [
            'erreur' => $erreur,
        ]);
    }

    protected function logout(): void
    {
        // on se déconnecte seulement avec le formulaire du header (POST + jeton)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Security::checkCsrfToken($_POST['csrf_token'] ?? null)) {
            session_unset();
            session_destroy();
        }
        header('Location: ' . BASE_URL);
        exit;
    }
}

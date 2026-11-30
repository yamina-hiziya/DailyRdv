<?php

namespace App\Controller;

use App\Controller\RdvController;

class Controller
{

    public function route(): void
    {
        try {
            if (isset($_GET['controller'])) {
                switch ($_GET['controller']) {
                    case 'rdv':
                        $rdvController = new RdvController();
                        $rdvController->route();
                        break;
                    case 'auth':
                        $authController = new AuthController();
                        $authController->route();
                        break;
                    default:
                        throw new \Exception("Le Controlleur n'existe pas");
                        break;
                }
            } else {
                $rdvController = new RdvController();
                $rdvController->home();
            }
        } catch (\Exception $e) {
            $this->render('errors/default', [
                'error' => $this->errorMessage($e)
            ]);
        }
    }

    protected function home(): void
    {
        $this->render('rdv/liste');
    }

    protected function render(string $path, array $params = []): void
    {
        $filePath = ROOT_PATH . '/templates/' . $path . '.php';
        try {
            if (!file_exists($filePath)) {
                throw new \Exception("Fichier non trouvé : " . $filePath);
            } else {
                extract($params);
                require_once $filePath;
            }
        } catch (\Exception $e) {
            $this->render('errors/default', [
                'error' => $this->errorMessage($e)
            ]);
        }
    }

    // les erreurs de base de données ne sont jamais affichées : elles révèlent la structure des tables
    // on garde le détail dans les logs du serveur
    protected function errorMessage(\Exception $e): string
    {
        if ($e instanceof \PDOException) {
            error_log('[DailyRdv] ' . $e->getMessage());
            return "Une erreur technique est survenue. Merci de réessayer plus tard.";
        }
        return $e->getMessage();
    }
}

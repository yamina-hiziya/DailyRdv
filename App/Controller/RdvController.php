<?php

namespace App\Controller;

use App\Repository\ServiceRepository;
use App\Repository\RendezVousRepository;
use App\Entity\RendezVous;
use App\Tools\Security;

class RdvController extends Controller
{

    public function route(): void
    {
        try {
            if (isset($_GET['action'])) {
                switch ($_GET['action']) {
                    case 'liste':
                        $this->liste();
                        break;
                    case 'form':
                        $this->form();
                        break;
                    case 'create':
                        $this->create();
                        break;
                    case 'annuler':
                        $this->annuler();
                        break;
                    default:
                        throw new \Exception("Cette action n'existe pas");
                        break;
                }
            } else {
                $this->home();
            }
        } catch (\Exception $e) {
            $this->render('errors/default', [
                'error' => $this->errorMessage($e)
            ]);
        }
    }

    public function home(): void
    {
        $this->render('rdv/home');
    }

    // le planning contient les noms des patients : réservé au praticien connecté
    protected function liste(): void
    {
        $this->checkPraticien();

        $repository = new RendezVousRepository();
        $rendezvousList = $repository->findAll();

        $this->render('rdv/liste', [
            'rendezvousList' => $rendezvousList,
        ]);
    }

    protected function form(): void
    {
        $serviceRepository = new ServiceRepository();
        $services = $serviceRepository->findAll();

        $this->render('rdv/form', [
            'services' => $services,
            'erreur' => null,
        ]);
    }

    protected function create(): void
    {
        $serviceRepository = new ServiceRepository();
        $services = $serviceRepository->findAll();

        $clientNom = trim($_POST['client_nom'] ?? '');
        $clientEmail = trim($_POST['client_email'] ?? '');
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $date = $_POST['date'] ?? '';
        $heure = $_POST['heure'] ?? '';
        $dateHeure = $date . ' ' . $heure . ':00';

        if ($clientNom === '' || $clientEmail === '' || $serviceId === 0 || $date === '' || $heure === '') {
            $this->render('rdv/form', [
                'services' => $services,
                'erreur' => 'Merci de remplir tous les champs.',
            ]);
            return;
        }

        $rendezvousRepository = new RendezVousRepository();

        if ($rendezvousRepository->isCreneauPris($serviceId, $dateHeure)) {
            $this->render('rdv/form', [
                'services' => $services,
                'erreur' => 'Ce créneau est déjà réservé, merci d\'en choisir un autre.',
            ]);
            return;
        }

        $rendezvous = new RendezVous();
        $rendezvous->setClientNom($clientNom);
        $rendezvous->setClientEmail($clientEmail);
        $rendezvous->setServiceId($serviceId);
        $rendezvous->setDateHeure($dateHeure);
        $rendezvous->setStatut('confirme');

        $rendezvousRepository->create($rendezvous);

        header('Location: ' . BASE_URL . '?controller=rdv&action=form&ok=1');
        exit;
    }

    // annulation : praticien connecté, formulaire POST et jeton CSRF valide
    protected function annuler(): void
    {
        $this->checkPraticien();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::checkCsrfToken($_POST['csrf_token'] ?? null)) {
            throw new \Exception("Action non autorisée");
        }

        $id = (int) ($_POST['id'] ?? 0);
        $repository = new RendezVousRepository();
        $repository->annuler($id);

        header('Location: ' . BASE_URL . '?controller=rdv&action=liste');
        exit;
    }

    // si le praticien n'est pas connecté, on le renvoie vers la connexion
    private function checkPraticien(): void
    {
        if (!Security::isLogged()) {
            header('Location: ' . BASE_URL . '?controller=auth&action=login');
            exit;
        }
    }
}

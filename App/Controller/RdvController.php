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
        $rendezvousRepository = new RendezVousRepository();

        $clientNom = trim($_POST['client_nom'] ?? '');
        $clientEmail = trim($_POST['client_email'] ?? '');
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $date = $_POST['date'] ?? '';
        $heure = $_POST['heure'] ?? '';

        $service = $serviceRepository->findOneById($serviceId);
        // on transforme la date et l'heure en objet DateTime pour faire les calculs
        $debut = \DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $heure);
        $erreur = null;

        // règles métier : on s'arrête à la première erreur
        if (!Security::checkCsrfToken($_POST['csrf_token'] ?? null)) {
            $erreur = 'Le formulaire a expiré, merci de réessayer.';
        } elseif ($clientNom === '' || mb_strlen($clientNom) > 100) {
            $erreur = 'Merci d\'indiquer votre nom (100 caractères maximum).';
        } elseif (!filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
            $erreur = 'Merci d\'indiquer un email valide.';
        } elseif (!$service) {
            $erreur = 'Merci de choisir un service.';
        } elseif (!$debut || $debut->format('Y-m-d H:i') !== $date . ' ' . $heure) {
            $erreur = 'Merci d\'indiquer une date et une heure valides.';
        } elseif ($debut <= new \DateTime()) {
            $erreur = 'Le rendez-vous doit être dans le futur.';
        } elseif ((int) $debut->format('N') > 5) {
            // N : 1 = lundi ... 7 = dimanche
            $erreur = 'Le cabinet est ouvert du lundi au vendredi.';
        } else {
            // la fin du rendez-vous dépend de la durée du service choisi
            $fin = (clone $debut)->modify('+' . $service->getDureeMinutes() . ' minutes');
            $ouverture = (clone $debut)->setTime(9, 0);
            $fermeture = (clone $debut)->setTime(18, 0);

            if ($debut < $ouverture || $fin > $fermeture) {
                $erreur = 'Le cabinet reçoit de 9h à 18h : le rendez-vous doit se terminer au plus tard à 18h.';
            } elseif ($rendezvousRepository->isCreneauPris($debut->format('Y-m-d H:i:s'), $fin->format('Y-m-d H:i:s'))) {
                $erreur = 'Ce créneau chevauche un rendez-vous existant, merci d\'en choisir un autre.';
            }
        }

        if ($erreur) {
            $this->render('rdv/form', [
                'services' => $services,
                'erreur' => $erreur,
            ]);
            return;
        }

        $rendezvous = new RendezVous();
        $rendezvous->setClientNom($clientNom);
        $rendezvous->setClientEmail($clientEmail);
        $rendezvous->setServiceId($serviceId);
        $rendezvous->setDateHeure($debut->format('Y-m-d H:i:s'));
        $rendezvous->setStatut('confirme');

        $rendezvousRepository->create($rendezvous);

        // on redirige pour éviter une double réservation si on rafraîchit la page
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

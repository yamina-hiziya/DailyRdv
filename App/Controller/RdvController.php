<?php

namespace App\Controller;

use App\Repository\ServiceRepository;
use App\Repository\RendezVousRepository;
use App\Entity\RendezVous;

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
                        throw new \Exception("Cette action n'existe pas : " . $_GET['action']);
                        break;
                }
            } else {
                $this->liste();
            }
        } catch (\Exception $e) {
            $this->render('errors/default', [
                'error' => $e->getMessage()
            ]);
        }
    }

    public function home(): void
    {
        $this->render('rdv/home');
    }

    protected function liste(): void
    {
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

        header('Location: ' . BASE_URL . '?controller=rdv&action=liste');
        exit;
    }

    protected function annuler(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $repository = new RendezVousRepository();
        $repository->annuler($id);

        header('Location: ' . BASE_URL . '?controller=rdv&action=liste');
        exit;
    }
}

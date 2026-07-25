<?php require_once __DIR__ . '/../header.php';
/** @var \App\Entity\Service[] $services */
/** @var string|null $erreur */

?>

<main>
    <div class="page-header">
        <i class="fas fa-calendar-plus"></i>
        <h1 class="mb-0">Prendre un rendez-vous</h1>
    </div>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-triangle-exclamation"></i> <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="<?php echo BASE_URL; ?>?controller=rdv&action=create">

            <div class="mb-3">
                <label for="client_nom" class="form-label"><i class="fas fa-user"></i>Nom :</label>
                <input type="text" id="client_nom" name="client_nom" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="client_email" class="form-label"><i class="fas fa-envelope"></i>Email :</label>
                <input type="email" id="client_email" name="client_email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="service_id" class="form-label"><i class="fas fa-stethoscope"></i>Service :</label>
                <select id="service_id" name="service_id" class="form-select" required>
                    <option value="">-- Choisissez un service --</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= $service->getId() ?>">
                            <?= htmlspecialchars($service->getNom()) ?>
                            (<?= $service->getDureeMinutes() ?> min — <?= number_format($service->getPrix(), 2) ?> €)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date" class="form-label"><i class="fas fa-calendar"></i>Date :</label>
                    <input type="date" id="date" name="date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="heure" class="form-label"><i class="fas fa-clock"></i>Heure :</label>
                    <input type="time" id="heure" name="heure" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check"></i> Confirmer le rendez-vous
            </button>
        </form>
    </div>
</main>

<?php require_once __DIR__ . '/../footer.php'; ?>
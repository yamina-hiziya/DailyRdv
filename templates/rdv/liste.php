<?php require_once __DIR__ . '/../header.php'; ?>

<main>
    <div class="page-header">
        <i class="fas fa-calendar-days"></i>
        <h1 class="mb-0">Planning des Rendez-vous</h1>
    </div>

    <?php if (empty($rendezvousList)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Aucun rendez-vous pour le moment.</p>
        </div>
    <?php else: ?>
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Date &amp; heure</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rendezvousList as $rdv): ?>
                    <tr>
                        <td><?= htmlspecialchars($rdv->getClientNom()) ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y à H\hi', strtotime($rdv->getDateHeure()))) ?></td>
                        <td>
                            <?php if ($rdv->getStatut() === 'annule'): ?>
                                <span class="badge bg-secondary">Annulé</span>
                            <?php else: ?>
                                <span class="badge bg-success">Confirmé</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($rdv->getStatut() !== 'annule'): ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>?controller=rdv&action=annuler" class="d-inline"
                                    onsubmit="return confirm('Annuler ce rendez-vous ?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Tools\Security::getCsrfToken()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $rdv->getId() ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-xmark"></i> Annuler
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="<?php echo BASE_URL; ?>?controller=rdv&action=form" class="btn btn-primary">
        <i class="fas fa-calendar-plus"></i> Prendre un rendez-vous
    </a>
</main>

<?php require_once __DIR__ . '/../footer.php'; ?>
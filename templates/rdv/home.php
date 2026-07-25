<?php require_once __DIR__ . '/../header.php'; ?>

<main>
    <div class="hero-section text-center py-5 mb-4">
        <h1 class="display-5 fw-bold">
            <i class="fas fa-user-doctor"></i>
            Cabinet Médical DailyRdv
        </h1>
        <p class="lead">
            Prenez rendez-vous en ligne facilement, à tout moment. Consultation standard ou approfondie,
            choisissez le créneau qui vous convient.
        </p>
        <a href="<?php echo BASE_URL; ?>?controller=rdv&action=form" class="btn btn-primary btn-lg mt-3">
            <i class="fas fa-calendar-plus"></i> Prendre rendez-vous
        </a>
    </div>

    <div class="row text-center g-4 mb-5">
        <div class="col-md-4">
            <div class="info-card">
                <i class="fas fa-bolt info-icon"></i>
                <h5>Consultations rapides</h5>
                <p>Des créneaux de 30 minutes pour les besoins courants.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <i class="fas fa-stethoscope info-icon"></i>
                <h5>Suivi approfondi</h5>
                <p>Des rendez-vous plus longs pour un accompagnement complet.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <i class="fas fa-calendar-check info-icon"></i>
                <h5>Gestion simplifiée</h5>
                <p>Consultez et annulez vos rendez-vous en quelques clics.</p>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../footer.php'; ?>
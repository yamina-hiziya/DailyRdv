<?php require_once __DIR__ . '/../header.php';
/** @var string|null $erreur */
?>

<main>
    <div class="page-header">
        <i class="fas fa-user-doctor"></i>
        <h1 class="mb-0">Espace praticien</h1>
    </div>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-triangle-exclamation"></i> <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="<?php echo BASE_URL; ?>?controller=auth&action=login">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Tools\Security::getCsrfToken()) ?>">

            <div class="mb-3">
                <label for="email" class="form-label"><i class="fas fa-envelope"></i>Email :</label>
                <input type="email" id="email" name="email" class="form-control" required autocomplete="email"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label"><i class="fas fa-lock"></i>Mot de passe :</label>
                <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-right-to-bracket"></i> Se connecter
            </button>
        </form>
    </div>
</main>

<?php require_once __DIR__ . '/../footer.php'; ?>
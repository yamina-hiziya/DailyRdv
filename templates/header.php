<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

    <title>DailyRdv</title>
</head>

<body>

    <div class="container">
        <header class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
            <img src="<?php echo BASE_URL; ?>assets/images/dailyrdv-logo-navbar.svg" alt="DailyRdv" height="65">

            <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0 align-items-center">
                <li><a href="<?php echo BASE_URL; ?>?controller=rdv&action=form" class="nav-link px-2 link-dark">Prendre rendez-vous</a></li>
                <?php if (\App\Tools\Security::isLogged()): ?>
                    <li><a href="<?php echo BASE_URL; ?>?controller=rdv&action=liste" class="nav-link px-2 link-dark">Planning</a></li>
                    <li>
                        <!-- déconnexion en POST avec jeton CSRF -->
                        <form method="POST" action="<?php echo BASE_URL; ?>?controller=auth&action=logout" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\App\Tools\Security::getCsrfToken()) ?>">
                            <button type="submit" class="btn btn-sm btn-outline-light ms-2">Déconnexion</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="<?php echo BASE_URL; ?>?controller=auth&action=login" class="nav-link px-2 link-dark">Espace praticien</a></li>
                <?php endif; ?>
            </ul>
        </header>
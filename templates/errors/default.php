<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Erreur</title>
</head>

<body>
    <h1>Une erreur est survenue</h1>
    <p><?= htmlspecialchars($error ?? 'Erreur inconnue') ?></p>
    <a href="<?php echo BASE_URL; ?>">Retour à l'accueil</a>
</body>

</html>
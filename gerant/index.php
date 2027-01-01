<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole('gerant');

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Gérant - Cafétéria CHCL</title>
</head>

<body>
    <h1>Bienvenue dans l'espace Gérant</h1>
    <p> Bonjour,
        <?= htmlspecialchars($_SESSION['prenom'], ENT_QUOTES, 'UTF-8') ?>
        <?= htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8') ?>
    </p>
</body>

</html>
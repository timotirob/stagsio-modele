<?php

declare(strict_types=1);

require __DIR__ . '/../config/amorce.php';

$recherche = trim($_GET['q'] ?? '');

// Partie 4 : remplacez ce tableau vide par quatre offres (des objets Offre).
$offres = [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stag'SIO · Offres de stage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Stag'SIO</h1>
    <p>Les offres de stage des étudiants de BTS SIO</p>
</header>
<main>
    <form method="get" class="recherche">
        <label for="q">Rechercher une offre</label>
        <input id="q" name="q" value="<?= e($recherche) ?>">
        <button type="submit">Rechercher</button>
    </form>

    <?php if ($recherche !== ''): ?>
        <p>Résultats pour : <strong><?= $recherche ?></strong></p>
    <?php endif; ?>

    <?php if ($offres === []): ?>
        <p class="vide">Aucune offre pour l'instant.</p>
    <?php endif; ?>
</main>
<footer>
    <a href="verifier.php">Vérifier mes classes</a>
</footer>
</body>
</html>

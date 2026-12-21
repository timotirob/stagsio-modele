<?php

declare(strict_types=1);

// Amorce : chaque page de public/ la charge en première ligne.
// Elle branche l'autoload de Composer, qui trouve seul les classes de src/ :
// la classe App\Domaine\Offre est cherchée dans src/Domaine/Offre.php.

$autoload = __DIR__ . '/../vendor/autoload.php';

if (!is_file($autoload)) {
    http_response_code(500);
    echo '<p>Les dépendances ne sont pas installées. Dans Git Bash, à la racine du dépôt :</p>';
    echo '<pre>docker compose exec web composer install</pre>';
    exit;
}

require $autoload;

/**
 * Échappe un texte avant de l'écrire dans une page HTML.
 */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

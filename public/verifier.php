<?php

declare(strict_types=1);

/*
 * Recette de la séance 1 : NE MODIFIEZ PAS CE FICHIER.
 *
 * Il vérifie que vos classes respectent les règles de gestion de Stag'SIO
 * données dans l'énoncé du TP. Il ne corrige rien : il constate.
 */

require __DIR__ . '/../config/amorce.php';

use App\Domaine\Entreprise;
use App\Domaine\Etudiant;
use App\Domaine\Offre;

const SIRET = '53705161700018';
const LUNDI = '2027-05-17';

/** Vrai si l'appel est refusé par une InvalidArgumentException. */
function estRefuse(callable $appel): bool
{
    try {
        $appel();
    } catch (InvalidArgumentException) {
        return true;
    }
    return false;
}

function uneEntreprise(): Entreprise
{
    return new Entreprise('Atelier du Marais', SIRET, 'Paris');
}

function uneOffre(int $duree = 6, string $debut = LUNDI): Offre
{
    return new Offre('Développeur PHP junior', uneEntreprise(), new DateTimeImmutable($debut), $duree);
}

function unEtudiant(string $option = 'SLAM'): Etudiant
{
    return new Etudiant('Hélène', 'Dupré', 'helene.dupre@stagsio.example', $option);
}

/** Les contrôles de forme, communs aux trois classes du domaine. */
function controlesDeForme(string $classe): array
{
    return [
        'Le fichier déclare strict_types=1' => function () use ($classe): bool {
            $source = (string) file_get_contents((string) (new ReflectionClass($classe))->getFileName());
            return preg_match('/declare\s*\(\s*strict_types\s*=\s*1\s*\)/', $source) === 1;
        },
        'Aucun attribut public' => fn (): bool =>
            (new ReflectionClass($classe))->getProperties(ReflectionProperty::IS_PUBLIC) === [],
        'Aucun setter : un objet valide le reste' => function () use ($classe): bool {
            foreach ((new ReflectionClass($classe))->getMethods(ReflectionMethod::IS_PUBLIC) as $methode) {
                if (str_starts_with($methode->getName(), 'set')) {
                    return false;
                }
            }
            return true;
        },
    ];
}

$regles = [
    Entreprise::class => [
        'Une entreprise se crée avec un nom, un SIRET et une ville, et les restitue' => function (): bool {
            $entreprise = new Entreprise('Atelier du Marais', SIRET, 'Paris');
            return $entreprise->getNom() === 'Atelier du Marais'
                && $entreprise->getSiret() === SIRET
                && $entreprise->getVille() === 'Paris';
        },
        'Le nom est enregistré sans les espaces du début et de la fin' => fn (): bool =>
            (new Entreprise('  Atelier du Marais  ', SIRET, 'Paris'))->getNom() === 'Atelier du Marais',
        'Un nom vide est refusé' => fn (): bool =>
            estRefuse(fn () => new Entreprise('   ', SIRET, 'Paris')),
        'Un SIRET de 13 chiffres est refusé' => fn (): bool =>
            estRefuse(fn () => new Entreprise('Atelier du Marais', '5370516170001', 'Paris')),
        'Un SIRET qui contient une lettre est refusé' => fn (): bool =>
            estRefuse(fn () => new Entreprise('Atelier du Marais', '5370516170001A', 'Paris')),
        'Un SIRET saisi avec des espaces est accepté, et enregistré sans espaces' => fn (): bool =>
            (new Entreprise('Atelier du Marais', '537 051 617 00018', 'Paris'))->getSiret() === SIRET,
        'getSiren() renvoie les 9 premiers chiffres du SIRET' => fn (): bool =>
            uneEntreprise()->getSiren() === '537051617',
    ],
    Offre::class => [
        'Une offre se crée avec un titre, une entreprise, une date de début et une durée, et les restitue' => function (): bool {
            $entreprise = uneEntreprise();
            $offre = new Offre('Développeur PHP junior', $entreprise, new DateTimeImmutable(LUNDI), 6);
            return $offre->getTitre() === 'Développeur PHP junior'
                && $offre->getEntreprise() === $entreprise
                && $offre->getDateDebut()->format('Y-m-d') === LUNDI
                && $offre->getDureeSemaines() === 6;
        },
        'Un titre vide est refusé' => fn (): bool =>
            estRefuse(fn () => new Offre(' ', uneEntreprise(), new DateTimeImmutable(LUNDI), 6)),
        'Une durée de 4 semaines et une durée de 8 semaines sont acceptées' => fn (): bool =>
            uneOffre(4)->getDureeSemaines() === 4 && uneOffre(8)->getDureeSemaines() === 8,
        'Une durée de 3 semaines est refusée' => fn (): bool => estRefuse(fn () => uneOffre(3)),
        'Une durée de 9 semaines est refusée' => fn (): bool => estRefuse(fn () => uneOffre(9)),
        'Un stage qui commence un mardi est refusé' => fn (): bool =>
            estRefuse(fn () => uneOffre(6, '2027-05-18')),
        'getDateFin() : 6 semaines à partir du lundi 17 mai 2027 finissent le vendredi 25 juin 2027' => fn (): bool =>
            uneOffre(6)->getDateFin()->format('Y-m-d') === '2027-06-25',
        'getDateFin() : 4 semaines à partir du lundi 17 mai 2027 finissent le vendredi 11 juin 2027' => fn (): bool =>
            uneOffre(4)->getDateFin()->format('Y-m-d') === '2027-06-11',
        'estUrgente() est vrai 14 jours avant le début' => fn (): bool =>
            uneOffre()->estUrgente(new DateTimeImmutable('2027-05-03')) === true,
        'estUrgente() est faux 15 jours avant le début' => fn (): bool =>
            uneOffre()->estUrgente(new DateTimeImmutable('2027-05-02')) === false,
        'estUrgente() est vrai le jour du début' => fn (): bool =>
            uneOffre()->estUrgente(new DateTimeImmutable(LUNDI)) === true,
        'estUrgente() est faux une fois le stage commencé' => fn (): bool =>
            uneOffre()->estUrgente(new DateTimeImmutable('2027-05-18')) === false,
    ],
    Etudiant::class => [
        'Un étudiant se crée avec un prénom, un nom, une adresse et une option, et les restitue' => function (): bool {
            $etudiant = unEtudiant();
            return $etudiant->getPrenom() === 'Hélène'
                && $etudiant->getNom() === 'Dupré'
                && $etudiant->getEmail() === 'helene.dupre@stagsio.example'
                && $etudiant->getOption() === 'SLAM';
        },
        "L'option SISR est acceptée" => fn (): bool => unEtudiant('SISR')->getOption() === 'SISR',
        'Une option autre que SLAM ou SISR est refusée' => fn (): bool =>
            estRefuse(fn () => unEtudiant('ALT')),
        'Un prénom vide est refusé' => fn (): bool =>
            estRefuse(fn () => new Etudiant('', 'Dupré', 'helene.dupre@stagsio.example', 'SLAM')),
        'Une adresse électronique invalide est refusée' => fn (): bool =>
            estRefuse(fn () => new Etudiant('Hélène', 'Dupré', 'helene.dupre@', 'SLAM')),
        'getNomComplet() renvoie le prénom puis le nom en majuscules, accents compris' => fn (): bool =>
            unEtudiant()->getNomComplet() === 'Hélène DUPRÉ',
    ],
];

$resultats = [];
$reussis = 0;
$total = 0;

foreach ($regles as $classe => $controles) {
    $fichier = 'src/' . str_replace(['App\\', '\\'], ['', '/'], $classe) . '.php';
    if (!class_exists($classe)) {
        $resultats[$classe] = ['introuvable' => $fichier, 'lignes' => []];
        $total += count($controles) + 3;
        continue;
    }
    $lignes = [];
    foreach (controlesDeForme($classe) + $controles as $regle => $controle) {
        $total++;
        try {
            $ok = $controle() === true;
            $detail = $ok ? '' : 'Règle non respectée.';
        } catch (Throwable $erreur) {
            $ok = false;
            $detail = $erreur::class . ' : ' . $erreur->getMessage();
        }
        if ($ok) {
            $reussis++;
        }
        $lignes[] = ['regle' => $regle, 'ok' => $ok, 'detail' => $detail];
    }
    $resultats[$classe] = ['introuvable' => null, 'lignes' => $lignes];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stag'SIO · Recette de la séance 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Recette de la séance 1</h1>
    <p><?= $reussis ?> règles respectées sur <?= $total ?>.</p>
</header>
<main>
    <?php foreach ($resultats as $classe => $resultat): ?>
        <h2><?= e($classe) ?></h2>
        <?php if ($resultat['introuvable'] !== null): ?>
            <p class="ko">Classe introuvable. Créez le fichier <code><?= e($resultat['introuvable']) ?></code>,
                avec l'espace de noms <code>App\Domaine</code>.</p>
        <?php else: ?>
            <table>
                <?php foreach ($resultat['lignes'] as $ligne): ?>
                    <tr>
                        <td class="<?= $ligne['ok'] ? 'ok' : 'ko' ?>"><?= $ligne['ok'] ? 'OK' : 'NON' ?></td>
                        <td>
                            <?= e($ligne['regle']) ?>
                            <?php if ($ligne['detail'] !== ''): ?>
                                <br><span class="detail"><?= e($ligne['detail']) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($reussis === $total): ?>
        <p class="ok">Toutes les règles sont respectées : commitez, puis poussez.</p>
    <?php endif; ?>
</main>
<footer>
    <a href="index.php">Retour aux offres</a>
</footer>
</body>
</html>

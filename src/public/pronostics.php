<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

require_once __DIR__ . '/traduction.php';
require_once __DIR__ . '/../classes/DatabaseInterface.php';
require_once __DIR__ . '/../classes/Database.php';

require_once __DIR__ . '/../classes/Matchs/Matchs.php';
require_once __DIR__ . '/../classes/Matchs/MatchsManager.php';

require_once __DIR__ . '/../classes/Competition/Competition.php';
require_once __DIR__ . '/../classes/Competition/CompetitionManager.php';

require_once __DIR__ . '/../classes/Equipe/Equipe.php';
require_once __DIR__ . '/../classes/Equipe/EquipeManager.php';

require_once __DIR__ . '/../classes/Pronostic/Pronostic.php';
require_once __DIR__ . '/../classes/Pronostic/PronosticManager.php';

use FootX\MatchsManager;
use FootX\CompetitionManager;
use FootX\EquipeManager;
use FootX\PronosticManager;

const DEFAULT_LANGUAGE = 'fr';

$language = DEFAULT_LANGUAGE;

if (
    isset($_COOKIE['language']) &&
    array_key_exists($_COOKIE['language'], $traduction)
) {
    $language = $_COOKIE['language'];
}

if (
    isset($_GET['language']) &&
    array_key_exists($_GET['language'], $traduction)
) {
    setcookie(
        'language',
        $_GET['language'],
        time() + 60 * 60 * 24 * 365,
        '/'
    );

    $language = $_GET['language'];
}

$otherLanguage = $language === 'fr' ? 'en' : 'fr';

$matchsManager = new MatchsManager();

$competitionManager =
    new CompetitionManager();

$equipeManager =
    new EquipeManager();

$pronosticManager =
    new PronosticManager();

const DATABASE_CONFIGURATION_FILE =
__DIR__ . '/../config/database.ini';

$config = parse_ini_file(
    DATABASE_CONFIGURATION_FILE,
    true
);

if (!$config) {
    throw new Exception(
        'Erreur lors de la lecture du fichier de configuration : '
            . DATABASE_CONFIGURATION_FILE
    );
}

$host = $config['host'];
$port = $config['port'];
$database = $config['database'];
$username = $config['username'];
$password = $config['password'];

$pdo = new PDO(
    "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
    $username,
    $password
);

$pdo->exec("SET time_zone = '+00:00'");

function e(mixed $valeur): string {
    return htmlspecialchars(
        (string)$valeur,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

$utc = new DateTimeZone('UTC');
$fuseauSuisse = new DateTimeZone('Europe/Zurich');

$debutJour = new DateTimeImmutable(
    'today',
    $fuseauSuisse
);

$finJour = $debutJour->modify('+1 day');

$debutJourUTC = $debutJour
    ->setTimezone($utc)
    ->format('Y-m-d H:i:s');

$finJourUTC = $finJour
    ->setTimezone($utc)
    ->format('Y-m-d H:i:s');

$matchs =
    $matchsManager
    ->getMatchsPronosticsDuJour(
        $debutJourUTC,
        $finJourUTC
    );

$competitions = [
    2001 => [
        'nom' => $traduction[$language]['competition_champions_league'],
        'matchs' => [],
    ],
    2021 => [
        'nom' => $traduction[$language]['competition_premier_league'],
        'matchs' => [],
    ],
    2014 => [
        'nom' => $traduction[$language]['competition_laliga'],
        'matchs' => [],
    ],
];

foreach ($matchs as $match) {

    $idCompetition =
        (int)$match['id_competition'];

    $competitions[$idCompetition]['matchs'][] =
        $match;
}

if ($language === 'fr') {

    $jours = [
        'Monday' => 'LUNDI',
        'Tuesday' => 'MARDI',
        'Wednesday' => 'MERCREDI',
        'Thursday' => 'JEUDI',
        'Friday' => 'VENDREDI',
        'Saturday' => 'SAMEDI',
        'Sunday' => 'DIMANCHE'
    ];
} else {

    $jours = [
        'Monday' => 'MONDAY',
        'Tuesday' => 'TUESDAY',
        'Wednesday' => 'WEDNESDAY',
        'Thursday' => 'THURSDAY',
        'Friday' => 'FRIDAY',
        'Saturday' => 'SATURDAY',
        'Sunday' => 'SUNDAY'
    ];
}

?>

<!DOCTYPE html>
<html lang="<?= $language ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= $traduction[$language]['pronostics_title'] ?>
    </title>

    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/pronostics.css">
</head>

<body class="pronostics">

    <header class="header">

        <a href="index.php" class="logo">
            <img src="../images/Logo_trophee.png" alt="Footix">
        </a>

        <nav>
            <ul>
                <li>
                    <a href="index.php">
                        <?= $traduction[$language]['nav_accueil'] ?>
                    </a>
                </li>

                <li>
                    <a href="pronostics.php">
                        <?= $traduction[$language]['nav_pronostics'] ?>
                    </a>
                </li>

                <li>
                    <a href="classement.php">
                        <?= $traduction[$language]['nav_classement'] ?>
                    </a>
                </li>

                <li>
                    <a href="reglement.php">
                        <?= $traduction[$language]['nav_reglement'] ?>
                    </a>
                </li>

                <li>
                    <a href="?language=<?= $otherLanguage ?>">
                        <?= strtoupper($otherLanguage) ?>
                    </a>
                </li>
            </ul>
        </nav>

        <a href="profil.php">
            P
        </a>

    </header>

    <main>

        <section class="hero">

            <img
                src="../images/pronostics.jpeg"
                alt=""
                class="hero-image">

            <p class="hero-slogan">
                <?= $traduction[$language]['pronostics_slogan'] ?>
            </p>

            <div class="hero-contenu">

                <h1>
                    <?= $traduction[$language]['nav_pronostics'] ?>
                </h1>

                <p>
                    <?= $traduction[$language]['pronostics_description'] ?>
                </p>

            </div>

        </section>

        <section class="pronostics-contenu">

            <h1>
                <?= $traduction[$language]['pronostics_titre'] ?>
                <?= e($debutJour->format('d/m/Y')) ?>
            </h1>

            <p>
                <?= $traduction[$language]['pronostics_horaires'] ?>
            </p>

            <p>
                <?= $traduction[$language]['pronostics_ouverts'] ?>
            </p>

            <?php foreach ($competitions as $competition): ?>

                <section class="competition">

                    <h2>
                        <?= e($competition['nom']) ?>
                    </h2>

                    <?php if ($competition['matchs'] === []): ?>

                        <p class="competition-vide">
                            <?= $traduction[$language]['pronostics_aucun_match'] ?>
                        </p>

                    <?php else: ?>

                        <?php foreach ($competition['matchs'] as $match): ?>

                            <?php

                            $debut =
                                (new DateTimeImmutable(
                                    $match['date'] . ' ' . $match['heure_debut'],
                                    $utc
                                ))->setTimezone(
                                    $fuseauSuisse
                                );


                            $cloture =
                                $debut->modify('-5 minutes');

                            ?>

                            <article class="match">

                                <div class="match-date">

                                    <?= $jours[$debut->format('l')] . ' ' . $debut->format('d/m') ?>

                                    <div class="match-prono">
                                        <button>1</button>
                                        <button>N</button>
                                        <button>2</button>
                                    </div>

                                </div>

                                <div class="match-centre">

                                    <div class="equipe">

                                        <img
                                            src="<?= e($match['logo_domicile']) ?>"
                                            alt="">

                                        <span>
                                            <?= e($match['domicile']) ?>
                                        </span>

                                    </div>

                                    <div class="score">

                                        <input type="number">
                                        VS
                                        <input type="number">

                                    </div>

                                    <div class="equipe">

                                        <img
                                            src="<?= e($match['logo_exterieur']) ?>"
                                            alt="">

                                        <span>
                                            <?= e($match['exterieur']) ?>
                                        </span>

                                    </div>

                                </div>

                                <div class="match-actions">

                                    <div class="match-heure">
                                        <?= e($debut->format('H:i')) ?>
                                    </div>

                                    <button>
                                        <?= $traduction[$language]['pronostics_valider'] ?>
                                    </button>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </section>

            <?php endforeach; ?>

        </section>

    </main>

    <footer class="footer">

        <a href="index.php" class="logo">
            FOOTIX
        </a>

        <nav>
            <ul>
                <li>
                    <a href="reglement.php">
                        <?= $traduction[$language]['footer_reglement'] ?>
                    </a>
                </li>

                <li>
                    <a href="contact.php">
                        <?= $traduction[$language]['footer_contact'] ?>
                    </a>
                </li>

                <li>
                    <a href="deconnexion.php">
                        <?= $traduction[$language]['footer_deconnexion'] ?>
                    </a>
                </li>
            </ul>
        </nav>

    </footer>

</body>

</html>

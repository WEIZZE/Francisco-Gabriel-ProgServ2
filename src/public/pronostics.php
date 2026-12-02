<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

require_once __DIR__ . '/traduction.php';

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

$requete = $pdo->prepare(
    "SELECT
        m.id,
        m.id_competition,
        m.date,
        m.heure_debut,
        d.nom AS domicile,
        d.logo AS logo_domicile,
        e.nom AS exterieur,
        e.logo AS logo_exterieur
     FROM matchs AS m
     JOIN equipes AS d ON d.id = m.id_equipe_d
     JOIN equipes AS e ON e.id = m.id_equipe_e
     JOIN statut_match AS s ON s.id = m.id_statut_match
     WHERE m.id_competition IN (2001, 2021, 2014)
       AND s.libelle = 'a venir'
       AND TIMESTAMP(m.date, m.heure_debut) >= ?
       AND TIMESTAMP(m.date, m.heure_debut) < ?
       AND TIMESTAMP(m.date, m.heure_debut)
           > DATE_ADD(UTC_TIMESTAMP(), INTERVAL 5 MINUTE)
     ORDER BY m.date, m.heure_debut, m.id"
);

$requete->execute([
    $debutJourUTC,
    $finJourUTC
]);

$matchs = $requete->fetchAll();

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

?>

<!DOCTYPE html>
<html lang="<?= $language ?>">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        <?= $traduction[$language]['pronostics_title'] ?>
    </title>
</head>

<body>

    <header>

        <nav>

            <a href="index.php">
                FOOTIX
            </a>

            <a href="index.php">
                <?= $traduction[$language]['nav_accueil'] ?>
            </a>

            <a href="pronostics.php">
                <?= $traduction[$language]['nav_pronostics'] ?>
            </a>

            <a href="classement.php">
                <?= $traduction[$language]['nav_classement'] ?>
            </a>

            <a href="reglement.php">
                <?= $traduction[$language]['nav_reglement'] ?>
            </a>

            <a href="?language=<?= $otherLanguage ?>">
                <?= strtoupper($otherLanguage) ?>
            </a>

        </nav>

    </header>

    <main>

        <h1>

            <?= $traduction[$language]['pronostics_titre'] ?>

            <?= e(
                $debutJour->format('d/m/Y')
            ) ?>

        </h1>

        <p>
            <?= $traduction[$language]['pronostics_horaires'] ?>
        </p>

        <p>
            <?= $traduction[$language]['pronostics_ouverts'] ?>
        </p>

        <?php foreach ($competitions as $competition): ?>

            <section>

                <h2>
                    <?= e($competition['nom']) ?>
                </h2>

                <?php if ($competition['matchs'] === []): ?>

                    <p>
                        <?= $traduction[$language]['pronostics_aucun_match'] ?>
                    </p>

                <?php else: ?>

                    <?php foreach ($competition['matchs'] as $match): ?>

                        <?php

                        $debut =
                            (new DateTimeImmutable(
                                $match['date']
                                    . ' '
                                    . $match['heure_debut'],
                                $utc
                            ))->setTimezone(
                                $fuseauSuisse
                            );

                        $cloture =
                            $debut->modify(
                                '-5 minutes'
                            );

                        ?>

                        <article>

                            <h3>

                                <div>

                                    <img
                                        src="<?= e($match['logo_domicile']) ?>"
                                        alt=""
                                        width="100"
                                        height="100">

                                    <?= e($match['domicile']) ?>

                                </div>

                                <div>

                                    <img
                                        src="<?= e($match['logo_exterieur']) ?>"
                                        alt=""
                                        width="100"
                                        height="100">

                                    <?= e($match['exterieur']) ?>

                                </div>

                            </h3>

                            <p>

                                <?= $traduction[$language]['pronostics_coup_envoi'] ?>

                                <?= e(
                                    $debut->format(
                                        'd/m/Y H:i'
                                    )
                                ) ?>

                            </p>

                            <p>

                                <?= $traduction[$language]['pronostics_cloture'] ?>

                                <?= e(
                                    $cloture->format(
                                        'H:i'
                                    )
                                ) ?>

                            </p>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </section>

        <?php endforeach; ?>

    </main>

    <footer>

        <a href="reglement.php">
            <?= $traduction[$language]['footer_reglement'] ?>
        </a>

        <a href="deconnexion.php">
            <?= $traduction[$language]['footer_deconnexion'] ?>
        </a>

    </footer>

</body>

</html>

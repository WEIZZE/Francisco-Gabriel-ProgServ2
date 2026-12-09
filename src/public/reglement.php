<?php
require_once __DIR__ . '/traduction.php';

// Langue par défaut
const DEFAULT_LANGUAGE = 'fr';

// Définit la langue par défaut
$language = DEFAULT_LANGUAGE;

// Vérifie si le cookie de langue est défini et valide
if (isset($_COOKIE['language']) && array_key_exists($_COOKIE['language'], $traduction)) {
    // Si le cookie est défini et valide, utilise la langue du cookie
    $language = $_COOKIE['language'];
}

if (isset($_GET['language']) && array_key_exists($_GET['language'], $traduction)) {
    // Enregistre la langue dans le cookie pendant un an, puis l'utilise
    setcookie('language', $_GET['language'], time() + 60 * 60 * 24 * 365, '/');
    $language = $_GET['language'];
}

// Langue proposée par le bouton de la navigation
$otherLanguage = $language === 'fr' ? 'en' : 'fr';
?>

<!DOCTYPE html>
<html lang="<?= $language ?>">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/reglement.css">
    <meta name="description" content="<?= htmlspecialchars($traduction[$language]['reglement_description']) ?>">

    <title><?= htmlspecialchars($traduction[$language]['reglement_title']) ?></title>
</head>


<body class="reglement">


    <!-- En-tête -->
    <header class="header">
        <a href="index.php" class="logo">
            <img src="../images/Logo_trophee.png" alt="FOOTIX">
        </a>


        <nav>
            <ul>
                <li><a href="./index.php"><?= $traduction[$language]['nav_accueil'] ?></a></li>
                <li><a href="./pronostics.php"><?= $traduction[$language]['nav_pronostics'] ?></a></li>
                <li><a href="./classement.php"><?= $traduction[$language]['nav_classement'] ?></a></li>
                <li><a href="./equipe.php"><?= $traduction[$language]['nav_equipe'] ?></a></li>
                <li><a href="./progression.php"><?= $traduction[$language]['nav_progression'] ?></a></li>
                <li><a href="?language=<?= $otherLanguage ?>" lang="<?= $otherLanguage ?>"><?= strtoupper($otherLanguage) ?></a></li>
            </ul>
        </nav>


        <a href="connexion.php"><?= htmlspecialchars($traduction[$language]['nav_connexion']) ?></a>
    </header>


    <main>


        <!-- Présentation -->
        <section class="hero">
            <img src="../images/arbitre.webp" alt="" class="hero-image">


            <p class="hero-slogan"><?= htmlspecialchars($traduction[$language]['slogan']) ?></p>


            <div class="hero-contenu">
                <h1 id="titre-reglement"><?= htmlspecialchars($traduction[$language]['reglement_titre']) ?></h1>


                <p>
                    <?= htmlspecialchars($traduction[$language]['reglement_intro']) ?>
                </p>
            </div>
        </section>


        <!-- Règles du jeu -->
        <div class="reglement-contenu">


            <!-- Choisir l'issue du match -->
            <section class="reglement-etape">
                <h2 id="titre-issue"><?= htmlspecialchars($traduction[$language]['reglement_issue_titre']) ?></h2>


                <div class="reglement-etape-contenu">
                    <p class="reglement-exemple">1 N 2</p>


                    <p class="reglement-description">
                        <?= htmlspecialchars($traduction[$language]['reglement_issue_texte']) ?>
                    </p>
                </div>
            </section>


            <!-- Pronostiquer le score exact -->
            <section
                class="reglement-etape reglement-etape-inversee">
                <h2 id="titre-score"><?= htmlspecialchars($traduction[$language]['reglement_score_titre']) ?></h2>


                <div class="reglement-etape-contenu">
                    <p class="reglement-description">
                        <?= htmlspecialchars($traduction[$language]['reglement_score_texte']) ?>
                    </p>


                    <p class="reglement-exemple">3 - 1</p>
                </div>
            </section>


            <!-- Gagner des points et progresser -->
            <section
                class="reglement-etape">
                <h2 id="titre-progression"><?= htmlspecialchars($traduction[$language]['reglement_sommet_titre']) ?></h2>


                <div class="reglement-etape-contenu">
                    <img
                        src="../images/Winner.png"
                        alt="<?= htmlspecialchars($traduction[$language]['reglement_illustration_alt']) ?>"
                        class="reglement-illustration">


                    <p class="reglement-description">
                        <?= htmlspecialchars($traduction[$language]['reglement_sommet_texte']) ?>
                    </p>
                </div>
            </section>


        </div>
    </main>


    <!-- Pied de page -->
    <footer class="footer">
        <a href="index.php" class="logo">
            <img src="../images/Logo_trophee.png" alt="FOOTIX">
        </a>


        <nav>
            <ul>
                <li>
                    <a href="reglement.php">
                        <?= htmlspecialchars($traduction[$language]['footer_reglement']) ?>
                    </a>
                </li>
                <li>
                    <a href="contact.php"><?= htmlspecialchars($traduction[$language]['footer_contact']) ?></a>
                </li>
                <li>
                    <a href="connexion.php"><?= htmlspecialchars($traduction[$language]['footer_deconnexion']) ?></a>
                </li>
            </ul>
        </nav>
    </footer>


</body>

</html>

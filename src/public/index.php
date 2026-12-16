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
    <link rel="stylesheet" href="./css/accueil.css">
    <meta name="description" content="<?= $traduction[$language]['accueil_description'] ?>">
    <title><?= $traduction[$language]['accueil_title'] ?></title>
</head>

<body class="accueil">

    <!-- En-tête -->
    <header class="header">
        <a href="index.php" class="logo">
            <img src="../images/Logo_trophee.png" alt="FOOTIX">
        </a>

        <nav>
            <ul>
                <li><a href="./pronostics.php"><?= $traduction[$language]['nav_pronostics'] ?></a></li>
                <li><a href="./classement.php"><?= $traduction[$language]['nav_classement'] ?></a></li>
                <li><a href="./reglement.php"><?= $traduction[$language]['nav_reglement'] ?></a></li>
                <li><a href="./equipe.php"><?= $traduction[$language]['nav_equipe'] ?></a></li>
                <li><a href="./progression.php"><?= $traduction[$language]['nav_progression'] ?></a></li>
                <li><a href="./administation.php">Admin</a></li>
                <li><a href="?language=<?= $otherLanguage ?>"><?= strtoupper($otherLanguage) ?></a></li>
            </ul>
        </nav>

        <a href="connexion.php"><?= $traduction[$language]['nav_connexion'] ?></a>
    </header>

    <main>

        <!-- Présentation -->
        <section class="hero">
            <img src="../images/Accueil_hero.jpg" alt="" class="hero-image">

            <p class="hero-slogan"><?= $traduction[$language]['slogan'] ?></p>

            <div class="hero-contenu">
                <h1 id="titre-accueil">
                    <?= $traduction[$language]['accueil_hero_debut'] ?>
                </h1>

                <div class="hero-presentation">
                    <p>
                        <?= $traduction[$language]['accueil_hero_texte'] ?>
                    </p>

                    <div class="hero-actions">
                        <a href="inscription.php"><?= $traduction[$language]['accueil_inscription'] ?></a>
                        <a href="connexion.php"><?= $traduction[$language]['nav_connexion'] ?></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Match à la une -->
        <section class="match-section">
            <header>
                <h2 id="titre-match"><?= $traduction[$language]['accueil_match_titre'] ?></h2>

                <p><?= $traduction[$language]['accueil_match_texte'] ?></p>
            </header>

            <article class="match">
                <header>
                    <h3><?= $traduction[$language]['accueil_match_nom'] ?></h3>
                    <p><?= $traduction[$language]['accueil_match_jour'] ?></p>
                    <p>21:00</p>
                </header>

                <div class="match-equipes">
                    <div class="equipe">
                        <img src="../images/FCPorto.webp" alt="Écusson du FC Porto">
                        <p>FC Porto</p>
                    </div>

                    <p class="match-score">
                        <span>-</span>
                        <span>VS</span>
                        <span>-</span>
                    </p>

                    <div class="equipe">
                        <img src="../images/FC_Barcelona.svg.webp" alt="Écusson du FC Barcelone">
                        <p><?= $traduction[$language]['accueil_barcelone'] ?></p>
                    </div>
                </div>

                <ul class="match-issues">
                    <li><?= $traduction[$language]['accueil_issue_1'] ?></li>
                    <li><?= $traduction[$language]['accueil_issue_n'] ?></li>
                    <li><?= $traduction[$language]['accueil_issue_2'] ?></li>
                </ul>

                <a href="./pronostics.php"><?= $traduction[$language]['accueil_pronostiquer'] ?></a>
            </article>
        </section>

        <!-- Aperçu du classement -->
        <section class="classement-section">
            <div class="classement-presentation">
                <h2 id="titre-classement"><?= $traduction[$language]['accueil_classement_titre'] ?></h2>

                <p>
                    <?= $traduction[$language]['accueil_classement_texte'] ?>
                </p>

                <a href="classement.php">
                    <?= $traduction[$language]['accueil_classement_lien'] ?>
                </a>
            </div>

            <table class="classement-tableau">
                <caption><?= $traduction[$language]['accueil_classement_legende'] ?></caption>

                <thead>
                    <tr>
                        <th scope="col"><?= $traduction[$language]['accueil_col_position'] ?></th>
                        <th scope="col"><?= $traduction[$language]['accueil_col_joueur'] ?></th>
                        <th scope="col"><?= $traduction[$language]['accueil_col_points'] ?></th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <th scope="row">Nico10</th>
                        <td>5 420</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <th scope="row">TheCoach</th>
                        <td>4 980</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <th scope="row">MayaGoal</th>
                        <td>4 615</td>
                    </tr>

                    <tr>
                        <td>28</td>
                        <th scope="row"><?= $traduction[$language]['accueil_vous'] ?></th>
                        <td>1 840</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Fonctionnement -->
        <section class="fonctionnement">
            <h2 id="titre-fonctionnement">
                <?= $traduction[$language]['accueil_fonct_ligne1'] ?><br>
                <?= $traduction[$language]['accueil_fonct_ligne2'] ?>
            </h2>

            <ol class="fonctionnement-etapes">
                <li>
                    <p>1 N 2</p>
                    <h3><?= $traduction[$language]['accueil_etape1_titre'] ?></h3>
                    <p><?= $traduction[$language]['accueil_etape1_texte'] ?></p>
                </li>

                <li>
                    <p>3 - 1</p>
                    <h3><?= $traduction[$language]['accueil_etape2_titre'] ?></h3>
                    <p><?= $traduction[$language]['accueil_etape2_texte'] ?></p>
                </li>

                <li>
                    <img src="../images/Winner.png" id="Winner">
                    <h3><?= $traduction[$language]['accueil_etape3_titre'] ?></h3>
                    <p><?= $traduction[$language]['accueil_etape3_texte'] ?></p>
                </li>
            </ol>
        </section>
    </main>

    <!-- Pied de page -->
    <footer class="footer">
        <a href="index.php">
            <img src="../images/Logo_trophee.png" class="logo">
        </a>

        <nav>
            <ul>
                <li><a href="./reglement.php"><?= $traduction[$language]['footer_reglement'] ?></a></li>
                <li><a href="./mailtest.php"><?= $traduction[$language]['footer_contact'] ?></a></li>
                <li><a href="./connexion.php"><?= $traduction[$language]['footer_deconnexion'] ?></a></li>
                <li><a href="./deconnexion.php">Deconnexion</a></li>
            </ul>
        </nav>
    </footer>

</body>

</html>

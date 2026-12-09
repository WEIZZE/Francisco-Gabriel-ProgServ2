<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: connexion.php');
    exit();
}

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
    <link rel="stylesheet" href="./css/classement.css">


    <meta
        name="description"
        content="<?= htmlspecialchars($traduction[$language]['classement_description']) ?>">


    <title><?= htmlspecialchars($traduction[$language]['classement_title']) ?></title>
</head>


<body class="classements">


    <!-- En-tête -->
    <header class="header">
        <a href="index.php" class="logo">
            <img src="../images/Logo_trophee.png" alt="FOOTIX">
        </a>


        <nav>
            <ul>
                <li><a href="./index.php"><?= $traduction[$language]['nav_accueil'] ?></a></li>
                <li><a href="./pronostics.php"><?= $traduction[$language]['nav_pronostics'] ?></a></li>
                <li><a href="./reglement.php"><?= $traduction[$language]['nav_reglement'] ?></a></li>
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
            <img
                src="../images/Podium.avif"
                alt=""
                class="hero-image">


            <p class="hero-slogan"><?= htmlspecialchars($traduction[$language]['slogan']) ?></p>


            <div class="hero-contenu">
                <h1><?= htmlspecialchars($traduction[$language]['classement_titre']) ?></h1>


                <p>
                    <?= htmlspecialchars($traduction[$language]['classement_intro']) ?>
                </p>
            </div>
        </section>


        <!-- Classement des joueurs -->
        <div class="classements-contenu">


            <!-- Filtres -->
            <div class="classements-filtres">
                <button type="button" class="actif"><?= htmlspecialchars($traduction[$language]['classement_filtre_global']) ?></button>
                <button type="button">Champions League</button>
                <button type="button">Premier League</button>
                <button type="button">La Liga</button>
            </div>


            <!-- Tableau -->
            <table class="classements-tableau">
                <thead>
                    <tr>
                        <th scope="col"><?= htmlspecialchars($traduction[$language]['classement_col_numero']) ?></th>
                        <th scope="col"><?= htmlspecialchars($traduction[$language]['classement_col_profil']) ?></th>
                        <th scope="col"><?= htmlspecialchars($traduction[$language]['classement_col_points']) ?></th>
                        <th scope="col"><?= htmlspecialchars($traduction[$language]['classement_col_rang']) ?></th>
                    </tr>
                </thead>


                <tbody>
                    <tr>
                        <td>01</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">P</span>
                                <span>ProProno_77</span>
                            </div>
                        </td>
                        <td>9'784</td>
                        <td>
                            <img src="../images/RankChallenger.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 1">
                        </td>
                    </tr>


                    <tr>
                        <td>02</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">B</span>
                                <span>BetMaster_CH</span>
                            </div>
                        </td>
                        <td>9'327</td>
                        <td>
                            <img src="../images/RankChallenger.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 1">
                        </td>
                    </tr>


                    <tr>
                        <td>03</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">W</span>
                                <span>WinStreak_23</span>
                            </div>
                        </td>
                        <td>8'583</td>
                        <td>
                            <img src="../images/RankMaster.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 2">
                        </td>
                    </tr>


                    <tr>
                        <td>04</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">O</span>
                                <span>OddHunter</span>
                            </div>
                        </td>
                        <td>8'351</td>
                        <td>
                            <img src="../images/RankMaster.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 2">
                        </td>
                    </tr>


                    <tr>
                        <td>05</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">G</span>
                                <span>GoalPredictor</span>
                            </div>
                        </td>
                        <td>7'980</td>
                        <td>
                            <img src="../images/RankGold.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 3">
                        </td>
                    </tr>


                    <tr>
                        <td>06</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">L</span>
                                <span>LuckyStrike_99</span>
                            </div>
                        </td>
                        <td>7'593</td>
                        <td>
                            <img src="../images/RankGold.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 3">
                        </td>
                    </tr>


                    <tr>
                        <td>07</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">S</span>
                                <span>SmartBet_Alex</span>
                            </div>
                        </td>
                        <td>7'443</td>
                        <td>
                            <img src="../images/RankSilver.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 3">
                        </td>
                    </tr>


                    <tr>
                        <td>08</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">T</span>
                                <span>TopTipster</span>
                            </div>
                        </td>
                        <td>6'826</td>
                        <td>
                            <img src="../images/RankSilver.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 4">
                        </td>
                    </tr>


                    <tr>
                        <td>09</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">G</span>
                                <span>GameAnalyst_42</span>
                            </div>
                        </td>
                        <td>6'535</td>
                        <td>
                            <img src="../images/RankBronze.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 4">
                        </td>
                    </tr>


                    <tr>
                        <td>10</td>
                        <td>
                            <div class="classements-profil">
                                <span class="profil-avatar">V</span>
                                <span>VictoryVault</span>
                            </div>
                        </td>
                        <td>6'323</td>
                        <td>
                            <img src="../images/RankBronze.webp" alt="<?= htmlspecialchars($traduction[$language]['classement_rang_alt']) ?> 4">
                        </td>
                    </tr>
                </tbody>
            </table>


        </div>
    </main>


    <!-- Pied de page -->
    <footer class="footer">
        <a href="index.php" class="logo">
            <img src="../images/Logo_trophee.png" alt="FOOTIX">
        </a>


        <nav>
            <ul>
                <li><a href="reglement.php"><?= htmlspecialchars($traduction[$language]['footer_reglement']) ?></a></li>
                <li><a href="contact.php"><?= htmlspecialchars($traduction[$language]['footer_contact']) ?></a></li>
                <li><a href="connexion.php"><?= htmlspecialchars($traduction[$language]['footer_connexion']) ?></a></li>
            </ul>
        </nav>
    </footer>


</body>


</html>

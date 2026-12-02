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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/progression.css">
    <title><?= htmlspecialchars($traduction[$language]['progression_title']) ?></title>
</head>


<body class="progression">


    <!-- En-tête -->
    <header class="header">
        <a href="index.php" class="logo">
            <img src="../images/Logo_trophee.png" alt="FOOTIX">
        </a>


        <nav>
            <ul>
                <li>
                    <a href="./pronostics.php"><?= htmlspecialchars($traduction[$language]['nav_pronostics']) ?></a>
                </li>
                <li>
                    <a href="./classement.php"><?= htmlspecialchars($traduction[$language]['nav_classement']) ?></a>
                </li>
                <li>
                    <a href="./reglement.php"><?= htmlspecialchars($traduction[$language]['nav_reglement']) ?></a>
                </li>
                <li>
                    <a href="?language=<?= $otherLanguage ?>" lang="<?= $otherLanguage ?>"><?= strtoupper($otherLanguage) ?></a>
                </li>
            </ul>
        </nav>


        <!-- Initiale du joueur connecté -->
        <a href="profil.php" class="profil-lien">P</a>
    </header>


    <main>


        <!-- Présentation -->
        <section class="hero">


            <!-- Image du bandeau -->
            <img src="../images/progression.jpeg" alt="" class="hero-image">


            <p class="hero-slogan"><?= htmlspecialchars($traduction[$language]['slogan']) ?></p>


            <div class="hero-contenu">
                <h1 id="titre-progression"><?= htmlspecialchars($traduction[$language]['progression_titre']) ?></h1>


                <p>
                    <?= htmlspecialchars($traduction[$language]['progression_intro']) ?>
                </p>
            </div>
        </section>


        <div class="progression-contenu">


            <!-- Filtres -->
            <nav class="progression-filtres">
                <ul>
                    <li>
                        <a href="progression.php" class="actif"><?= htmlspecialchars($traduction[$language]['progression_filtre_global']) ?></a>
                    </li>
                    <li>
                        <a href="progression.php?ligue=champions-league">Champions League</a>
                    </li>
                    <li>
                        <a href="progression.php?ligue=premier-league">Premier League</a>
                    </li>
                    <li>
                        <a href="progression.php?ligue=la-liga">La Liga</a>
                    </li>
                </ul>
            </nav>


            <!-- Échelle des rangs : "atteint" pour les rangs déjà débloqués -->
            <ol class="progression-rangs">
                <li class="atteint"><img src="" alt=""></li>
                <li class="atteint"><img src="" alt=""></li>
                <li class="atteint"><img src="" alt=""></li>
                <li class="atteint"><img src="" alt=""></li>
                <li class="atteint"><img src="" alt=""></li>
                <li><img src="" alt=""></li>
                <li><img src="" alt=""></li>
                <li><img src="" alt=""></li>
                <li><img src="" alt=""></li>
                <li><img src="" alt=""></li>
            </ol>


            <!-- Rang actuel -->
            <section class="progression-actuel">
                <div class="progression-actuel-points">


                    <!-- Badge du rang actuel -->
                    <img src="" alt="">


                    <p>3866 <?= htmlspecialchars($traduction[$language]['progression_points']) ?></p>
                </div>


                <p class="progression-titre"><?= htmlspecialchars($traduction[$language]['progression_titre_label']) ?> Grand FAN</p>
            </section>


            <!-- Classements -->
            <section class="progression-classement">
                <h2 id="titre-classement"><?= htmlspecialchars($traduction[$language]['progression_ton_classement']) ?></h2>


                <ul class="progression-cartes">
                    <li class="actif">
                        <h3><?= htmlspecialchars($traduction[$language]['progression_filtre_global']) ?></h3>
                        <p><?= position(28, $language) ?></p>
                    </li>


                    <li>
                        <h3>Champions League</h3>
                        <p><?= position(16, $language) ?></p>
                    </li>


                    <li>
                        <h3>Premier League</h3>
                        <p><?= position(44, $language) ?></p>
                    </li>


                    <li>
                        <h3>La Liga</h3>
                        <p><?= position(19, $language) ?></p>
                    </li>
                </ul>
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
                    <a href="reglement.php"><?= htmlspecialchars($traduction[$language]['footer_reglement']) ?></a>
                </li>
                <li>
                    <a href="contact.php"><?= htmlspecialchars($traduction[$language]['footer_contact']) ?></a>
                </li>
                <li>
                    <a href="deconnexion.php"><?= htmlspecialchars($traduction[$language]['footer_deconnexion']) ?></a>
                </li>
            </ul>
        </nav>
    </footer>


</body>



</html>

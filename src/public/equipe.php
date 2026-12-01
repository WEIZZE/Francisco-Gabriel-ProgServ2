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
    <link rel="stylesheet" href="./css/equipe.css">
    <title><?= htmlspecialchars($traduction[$language]['equipe_title']) ?></title>
</head>


<body class="equipe">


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
                    <a href="./classements.php"><?= htmlspecialchars($traduction[$language]['nav_classement']) ?></a>
                </li>
                <li>
                    <a href="./reglement.php"><?= htmlspecialchars($traduction[$language]['nav_reglement']) ?></a>
                </li>
                <li>
                    <a href="?language=<?= $otherLanguage ?>" lang="<?= $otherLanguage ?>"><?= strtoupper($otherLanguage) ?></a>
                </li>
            </ul>
        </nav>
    </header>


    <main>


        <!-- Présentation -->
        <section class="hero">


            <!-- Image du bandeau (mosaïque d'écussons) -->
            <img src="../images/visuel-ligue-des-champions.jpg" alt="" class="hero-image">


            <p class="hero-slogan"><?= htmlspecialchars($traduction[$language]['slogan']) ?></p>


            <div class="hero-contenu">
                <h1 id="titre-equipe"><?= htmlspecialchars($traduction[$language]['equipe_titre']) ?></h1>


                <p>
                    <?= htmlspecialchars($traduction[$language]['equipe_intro']) ?>
                </p>
            </div>
        </section>


        <!-- Choix de l'équipe -->
        <section class="equipe-contenu">


            <!-- Filtres -->
            <nav class="equipe-filtres">
                <ul>
                    <li>
                        <a href="equipe.php" class="actif"><?= htmlspecialchars($traduction[$language]['equipe_filtre_global']) ?></a>
                    </li>
                    <li>
                        <a href="equipe.php?ligue=champions-league">Champions League</a>
                    </li>
                    <li>
                        <a href="equipe.php?ligue=premier-league">Premier League</a>
                    </li>
                    <li>
                        <a href="equipe.php?ligue=la-liga">La Liga</a>
                    </li>
                </ul>
            </nav>


            <!-- Liste des équipes -->
            <form action="equipe.php" method="post">


                <ul class="equipe-liste">


                    <!-- Équipe 1 : FC Barcelone -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="fc-barcelone">
                            <img src="" alt="">
                        </label>
                    </li>


                    <!-- Équipe 2 : FC Porto (sélectionnée sur la maquette) -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="fc-porto" checked>
                            <img src="" alt="">
                        </label>
                    </li>


                    <!-- Équipe 3 : Paris Saint-Germain -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="psg">
                            <img src="" alt="">
                        </label>
                    </li>


                    <!-- Équipe 4 : Manchester City -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="manchester-city">
                            <img src="" alt="">
                        </label>
                    </li>


                    <!-- Équipe 5 : Bayern Munich -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="bayern-munich">
                            <img src="" alt="">
                        </label>
                    </li>


                    <!-- Équipe 6 : Inter Milan -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="inter-milan">
                            <img src="" alt="">
                        </label>
                    </li>


                    <!-- Équipe 7 : Real Madrid -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="real-madrid">
                            <img src="" alt="">
                        </label>
                    </li>


                    <!-- Équipe 8 : Atlético de Madrid -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="atletico-madrid">
                            <img src="" alt="">
                        </label>
                    </li>


                    <!-- Équipe 9 : Galatasaray -->
                    <li>
                        <label class="equipe-carte">
                            <input type="radio" name="equipe" value="galatasaray">
                            <img src="" alt="">
                        </label>
                    </li>


                </ul>


                <button type="submit" class="equipe-valider"><?= htmlspecialchars($traduction[$language]['equipe_valider']) ?></button>
            </form>
        </section>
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

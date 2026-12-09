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
    <link rel="stylesheet" href="./css/profil.css">
    <title><?= htmlspecialchars($traduction[$language]['profil_title']) ?></title>
</head>


<body class="profil">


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
                <li><a href="./reglement.php"><?= $traduction[$language]['nav_reglement'] ?></a></li>
                <li><a href="./equipe.php"><?= $traduction[$language]['nav_equipe'] ?></a></li>
                <li><a href="./progression.php"><?= $traduction[$language]['nav_progression'] ?></a></li>
                <li><a href="?language=<?= $otherLanguage ?>" lang="<?= $otherLanguage ?>"><?= strtoupper($otherLanguage) ?></a></li>
            </ul>
        </nav>


        <a href="profil.php">
            P
        </a>

    </header>


    <main class="profil-contenu">


        <!-- Titre et rang -->
        <section class="profil-entete">
            <h1 id="titre-profil"><?= htmlspecialchars(sprintf($traduction[$language]['profil_titre'], $_SESSION['username'])) ?></h1>


            <!-- Badge du rang -->
            <img src="" alt="" class="profil-rang">
        </section>


        <div class="profil-grille">


            <!-- Photo de profil -->
            <img src="" alt="" class="profil-photo">


            <div class="profil-details">


                <!-- Chiffres clés -->
                <ul class="profil-infos">
                    <li><?= htmlspecialchars($traduction[$language]['profil_nb_pronostics']) ?> <?= nombre(1043, $language) ?></li>
                    <li><?= htmlspecialchars($traduction[$language]['profil_gagnes']) ?> <?= nombre(953, $language) ?></li>
                    <li><?= htmlspecialchars($traduction[$language]['profil_perdus']) ?> <?= nombre(90, $language) ?></li>
                </ul>


                <!-- Équipe et description -->
                <ul class="profil-infos">
                    <li><?= htmlspecialchars($traduction[$language]['profil_equipe']) ?> FC Barcelone</li>
                    <li>
                        <?= htmlspecialchars($traduction[$language]['profil_description']) ?> “Je suis le meilleur pronostiqueur
                        Viens me défier &gt;:D”
                    </li>
                </ul>


                <!-- Statistiques -->
                <section class="profil-bloc">
                    <h2 id="titre-statistiques"><?= htmlspecialchars($traduction[$language]['profil_statistiques']) ?></h2>


                    <!-- Graphique d'évolution -->
                    <div class="profil-graphique">
                        <img src="" alt="">
                    </div>
                </section>


                <!-- Historique -->
                <section class="profil-bloc">
                    <h2 id="titre-historique"><?= htmlspecialchars($traduction[$language]['profil_historique']) ?></h2>


                    <ul class="profil-historique">
                        <li>3 - PSG VS Liverpool - 2 : <?= htmlspecialchars($traduction[$language]['profil_victoire']) ?></li>
                        <li>1 - ManUtd VS ManCity - 2 : <?= htmlspecialchars($traduction[$language]['profil_defaite']) ?></li>
                        <li>2 - Real Madrid VS FC Barcelone - 5 : <?= htmlspecialchars($traduction[$language]['profil_victoire']) ?></li>
                    </ul>


                    <a href="historique.php" class="profil-plus"><?= htmlspecialchars($traduction[$language]['profil_voir_plus']) ?></a>
                </section>


            </div>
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

<?php

session_start();

// if (!isset($_SESSION['user_id'])) {

//     header('Location: connexion.php');
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/progression.css">
    <title>FOOX - Progression</title>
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
                    <a href="./pronostics.php">Pronostics</a>
                </li>
                <li>
                    <a href="./classements.php">Classements</a>
                </li>
                <li>
                    <a href="./reglement.php">Règlement</a>
                </li>
                <li>
                    <a href="./battles.php">Battles</a>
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

            <p class="hero-slogan">Pronostique. Vibre. Domine.</p>

            <div class="hero-contenu">
                <h1 id="titre-progression">Progression</h1>

                <p>
                    Visualise ton évolution globale et compare tes
                    classements par compétition.
                </p>
            </div>
        </section>

        <div class="progression-contenu">

            <!-- Filtres -->
            <nav class="progression-filtres">
                <ul>
                    <li>
                        <a href="progression.php" class="actif">Global</a>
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

                    <p>3866 pts.</p>
                </div>

                <p class="progression-titre">Titre : Grand FAN</p>
            </section>

            <!-- Classements -->
            <section class="progression-classement">
                <h2 id="titre-classement">Ton classement</h2>

                <ul class="progression-cartes">
                    <li class="actif">
                        <h3>Global</h3>
                        <p>28ème</p>
                    </li>

                    <li>
                        <h3>Champions League</h3>
                        <p>16ème</p>
                    </li>

                    <li>
                        <h3>Premier League</h3>
                        <p>44ème</p>
                    </li>

                    <li>
                        <h3>La Liga</h3>
                        <p>19ème</p>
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
                    <a href="reglement.php">Règlement</a>
                </li>
                <li>
                    <a href="contact.php">Contact</a>
                </li>
                <li>
                    <a href="deconnexion.php">Déconnexion</a>
                </li>
            </ul>
        </nav>
    </footer>

</body>


</html>

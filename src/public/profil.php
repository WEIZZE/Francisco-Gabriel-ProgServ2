<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: connexion.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/profil.css">
    <title>FOOTX - Profil</title>
</head>

<body class="profil">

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
    </header>

    <main class="profil-contenu">

        <!-- Titre et rang -->
        <section class="profil-entete">
            <h1 id="titre-profil">Profil de ProProno_77</h1>

            <!-- Badge du rang -->
            <img src="" alt="" class="profil-rang">
        </section>

        <div class="profil-grille">

            <!-- Photo de profil -->
            <img src="" alt="" class="profil-photo">

            <div class="profil-details">

                <!-- Chiffres clés -->
                <ul class="profil-infos">
                    <li>N° Pronostics : 1’043</li>
                    <li>Pronostics gagnés : 953</li>
                    <li>Pronostics perdus : 90</li>
                </ul>

                <!-- Équipe et description -->
                <ul class="profil-infos">
                    <li>Équipe type : FC Barcelone</li>
                    <li>
                        Description : “Je suis le meilleur pronostiqueur
                        Viens me défier >:D”
                    </li>
                </ul>

                <!-- Statistiques -->
                <section class="profil-bloc">
                    <h2 id="titre-statistiques">Statistiques</h2>

                    <!-- Graphique d'évolution -->
                    <div class="profil-graphique">
                        <img src="" alt="">
                    </div>
                </section>

                <!-- Historique -->
                <section class="profil-bloc">
                    <h2 id="titre-historique">Historique</h2>

                    <ul class="profil-historique">
                        <li>3 - PSG VS Liverpool - 2 : Victoire</li>
                        <li>1 - ManUtd VS ManCity - 2 : Défaite</li>
                        <li>2 - Real Madrid VS FC Barcelone - 5 : Victoire</li>
                    </ul>

                    <a href="historique.php" class="profil-plus">Voir Plus</a>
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

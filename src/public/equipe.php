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
    <link rel="stylesheet" href="./css/equipe.css">
    <title>FOOTX - Equipe</title>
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

    <main>

        <!-- Présentation -->
        <section class="hero">

            <!-- Image du bandeau (mosaïque d'écussons) -->
            <img src="../images/visuel-ligue-des-champions.jpg" alt="" class="hero-image">

            <p class="hero-slogan">Pronostique. Vibre. Domine.</p>

            <div class="hero-contenu">
                <h1 id="titre-equipe">Equipe</h1>

                <p>
                    Choisis ton équipe préférée. Elle apparaîtra sur
                    ton profil et personnalisera ton expérience.
                </p>
            </div>
        </section>

        <!-- Choix de l'équipe -->
        <section class="equipe-contenu">

            <!-- Filtres -->
            <nav class="equipe-filtres">
                <ul>
                    <li>
                        <a href="equipe.php" class="actif">Global</a>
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

                <button type="submit" class="equipe-valider">Valider mon équipe</button>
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

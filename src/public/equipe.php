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
    <title>Document</title>
</head>

<body>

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

            <!-- Initiale du joueur connecté -->
            <a href="profil.php" class="profil-lien">P</a>
        </header>

        <main>

            <!-- Présentation -->
            <section class="hero">
                <img
                    src="../images/Equipe_hero.jpg"
                    alt=""
                    class="hero-image">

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

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="fc-barcelone">
                                <img src="../images/FC_Barcelona.svg.webp" alt="FC Barcelone">
                            </label>
                        </li>

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="fc-porto" checked>
                                <img src="../images/FCPorto.webp" alt="FC Porto">
                            </label>
                        </li>

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="psg">
                                <img src="../images/PSG.webp" alt="Paris Saint-Germain">
                            </label>
                        </li>

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="manchester-city">
                                <img src="../images/Manchester_City.webp" alt="Manchester City">
                            </label>
                        </li>

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="bayern-munich">
                                <img src="../images/Bayern_Munich.webp" alt="FC Bayern Munich">
                            </label>
                        </li>

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="inter-milan">
                                <img src="../images/Inter_Milan.webp" alt="Inter Milan">
                            </label>
                        </li>

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="real-madrid">
                                <img src="../images/Real_Madrid.webp" alt="Real Madrid">
                            </label>
                        </li>

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="atletico-madrid">
                                <img src="../images/Atletico_Madrid.webp" alt="Atlético de Madrid">
                            </label>
                        </li>

                        <li>
                            <label class="equipe-carte">
                                <input type="radio" name="equipe" value="galatasaray">
                                <img src="../images/Galatasaray.webp" alt="Galatasaray">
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

</body>

</html>

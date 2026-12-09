<?php

session_start();

require_once __DIR__ . '/../classes/DatabaseInterface.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utilisateur/Utilisateur.php';
require_once __DIR__ . '/../classes/Utilisateur/UtilisateurManager.php';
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

use FootX\UtilisateurManager;

$erreurs = [];
$succes = '';

$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pseudo = trim($_POST['pseudo']);
    $email = trim($_POST['email']);
    $motDePasse = $_POST['mot_de_passe'];

    try {

        $utilisateurManager = new UtilisateurManager();

        $utilisateurManager->validerInscription(
            $pseudo,
            $email,
            $motDePasse
        );

        $hashedPassword = password_hash(
            $motDePasse,
            PASSWORD_DEFAULT
        );

        $utilisateurManager->addUtilisateur(
            $pseudo,
            $email,
            $hashedPassword
        );

        $succes =
            "Inscription réussie.";

        $pseudo = '';
        $email = '';
    } catch (Exception $e) {

        $erreurs[] = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="<?= $language ?>">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/inscription.css">
    <title><?= htmlspecialchars($traduction[$language]['inscription_title']) ?></title>
</head>



<body class="inscription">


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


        <a href="connexion.php"><?= htmlspecialchars($traduction[$language]['nav_connexion']) ?></a>
    </header>


    <main>


        <!-- Inscription -->
        <section class="inscription-contenu" aria-labelledby="titre-inscription">
            <h1 id="titre-inscription"><?= htmlspecialchars($traduction[$language]['inscription_titre']) ?></h1>


            <?php foreach ($erreurs as $erreur): ?>
                <p><?= htmlspecialchars($traduction[$language][$erreur] ?? $erreur) ?></p>
            <?php endforeach; ?>


            <?php if ($succes): ?>
                <p><?= htmlspecialchars($traduction[$language][$succes] ?? $succes) ?></p>
            <?php endif; ?>


            <form method="POST">


                <label for="pseudo">
                    <?= htmlspecialchars($traduction[$language]['inscription_pseudo']) ?>
                </label>
                <br>


                <input
                    type="text"
                    id="pseudo"
                    name="pseudo"
                    value="<?= htmlspecialchars($pseudo) ?>"
                    required>


                <br><br>


                <label for="mot_de_passe">
                    <?= htmlspecialchars($traduction[$language]['inscription_mot_de_passe']) ?>
                </label>
                <br>


                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    required>


                <br><br>


                <label for="email">
                    <?= htmlspecialchars($traduction[$language]['inscription_email']) ?>
                </label>
                <br>


                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    required>


                <br><br>


                <button type="submit">
                    <?= htmlspecialchars($traduction[$language]['inscription_bouton']) ?>
                </button>


            </form>


            <p class="connexion-lien">
                <?= htmlspecialchars($traduction[$language]['inscription_deja_compte']) ?>
                <a href="connexion.php"><?= htmlspecialchars($traduction[$language]['inscription_connecte_toi']) ?></a>
            </p>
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

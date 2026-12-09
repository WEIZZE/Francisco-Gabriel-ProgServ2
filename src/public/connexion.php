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
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $motDePasse = $_POST['mot_de_passe'];

    $utilisateurManager = new UtilisateurManager();

    $utilisateur = $utilisateurManager->getUtilisateurParEmail($email);

    if (
        $utilisateur && password_verify(
            $motDePasse,
            $utilisateur->getMotDePasse()
        )
    ) {

        $_SESSION['user_id'] = $utilisateur->getId();
        $_SESSION['username'] = $utilisateur->getPseudo();
        $_SESSION['role'] = $utilisateur->getRoles();


        header('Location: index.php');
        exit();
    } else {

        $erreurs[] = 'erreur_identifiants';
    }
}
?>

<!DOCTYPE html>
<html lang="<?= $language ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/connexion.css">
    <link rel="stylesheet" href="./css/style.css">
    <title><?= htmlspecialchars($traduction[$language]['connexion_title']) ?></title>
</head>

<body class="connexion">

    <!-- En-tête -->
    <header class="header">
        <a href="index.php" class="logo">
            <img src="../images/Logo_trophee.png" alt="FOOTIX">
        </a>

        <nav>
            <ul>
                <li>
                    <a href="./index.php"><?= htmlspecialchars($traduction[$language]['nav_accueil']) ?></a>
                </li>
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

        <a href="inscription.php"><?= htmlspecialchars($traduction[$language]['nav_inscription']) ?></a>
    </header>

    <main>
        <!-- Connexion -->
        <section class="connexion-contenu">
            <h1 id="titre-connexion"><?= htmlspecialchars($traduction[$language]['connexion_titre']) ?></h1>


            <?php foreach ($erreurs as $erreur): ?>
                <p><?= htmlspecialchars($traduction[$language][$erreur] ?? $erreur) ?></p>
            <?php endforeach; ?>

            <form method="POST">

                <label for="email">
                    <?= htmlspecialchars($traduction[$language]['connexion_email']) ?>
                </label>
                <br>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    required>

                <br><br>

                <label for="mot_de_passe">
                    <?= htmlspecialchars($traduction[$language]['connexion_mot_de_passe']) ?>
                </label>
                <br>

                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    required>

                <br><br>

                <button type="submit">
                    <?= htmlspecialchars($traduction[$language]['connexion_bouton']) ?>
                </button>

            </form>

            <p class="inscription-lien">
                <?= htmlspecialchars($traduction[$language]['connexion_pas_de_compte']) ?>
                <a href="inscription.php">
                    <?= htmlspecialchars($traduction[$language]['connexion_inscris_toi']) ?>
                </a>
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

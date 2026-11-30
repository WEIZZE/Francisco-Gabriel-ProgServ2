<?php

session_start();

require_once __DIR__ . '/../classes/DatabaseInterface.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utilisateur/Utilisateur.php';
require_once __DIR__ . '/../classes/Utilisateur/UtilisateurManager.php';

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

        header('Location: index.php');
        exit();
    } else {

        $erreurs[] =
            "Email ou mot de passe incorrect.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/connexion.css">
    <link rel="stylesheet" href="./css/style.css">
    <title>FOOTX</title>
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
                    <a href="./index.php">Accueil</a>
                </li>
                <li>
                    <a href="./pronostics.php">Pronostics</a>
                </li>
                <li>
                    <a href="./classement.php">Classement</a>
                </li>
                <li>
                    <a href="./reglement.php">Règlement</a>
                </li>
            </ul>
        </nav>

        <a href="inscription.php">Inscription</a>
    </header>

    <main>

        <!-- Connexion -->
        <section class="connexion-contenu">
            <h1 id="titre-connexion">Connexion</h1>

            <?php foreach ($erreurs as $erreur): ?>
                <p><?= htmlspecialchars($erreur) ?></p>
            <?php endforeach; ?>

            <form method="POST">

                <label for="email">
                    Adresse mail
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
                    Mot de passe
                </label>
                <br>

                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    required>

                <br><br>

                <button type="submit">
                    Connexion
                </button>

            </form>

            <p class="inscription-lien">
                Tu n'as pas de compte ?
                <a href="inscription.php">
                    Inscris-toi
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

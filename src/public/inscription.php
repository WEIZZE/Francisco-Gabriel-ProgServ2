<?php

session_start();

require_once __DIR__ . '/../classes/DatabaseInterface.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utilisateur/Utilisateur.php';
require_once __DIR__ . '/../classes/Utilisateur/UtilisateurManager.php';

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
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/inscription.css">
    <title>FOOTIX — Inscription</title>
</head>


<body class="inscription">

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

        <a href="connexion.php">Connexion</a>
    </header>

    <main>

        <!-- Inscription -->
        <section class="inscription-contenu" aria-labelledby="titre-inscription">
            <h1 id="titre-inscription">Inscription</h1>

            <?php foreach ($erreurs as $erreur): ?>
                <p><?= htmlspecialchars($erreur) ?></p>
            <?php endforeach; ?>

            <?php if ($succes): ?>
                <p><?= htmlspecialchars($succes) ?></p>
            <?php endif; ?>

            <form method="POST">

                <label for="pseudo">
                    Username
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
                    Mot de passe
                </label>
                <br>

                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    required>

                <br><br>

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

                <button type="submit">
                    Inscription
                </button>

            </form>

            <p class="connexion-lien">
                Tu as déjà un compte ?
                <a href="connexion.php">Connecte-toi →</a>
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

<?php

session_start();

if (
    !isset($_SESSION['user_id'])
    || $_SESSION['role'] !== 'admin'
) {

    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/../classes/DatabaseInterface.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utilisateur/Utilisateur.php';
require_once __DIR__ . '/../classes/Utilisateur/UtilisateurManager.php';

use FootX\UtilisateurManager;

$utilisateurManager = new UtilisateurManager();

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['supprimer'])
) {

    $utilisateurManager->deleteUtilisateur(
        (int)$_POST['id_utilisateur']
    );

    header('Location: administration.php');
    exit();
}

$utilisateurs =
    $utilisateurManager->getUtilisateurs();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        FOOTIX - Administration
    </title>

    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/administration.css">

</head>

<body>

    <header class="header">

        <a href="index.php" class="logo">
            FOOTIX
        </a>

        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="administration.php">Administration</a></li>
                <li><a href="deconnexion.php">Déconnexion</a></li>
            </ul>
        </nav>

    </header>

    <main>

        <section class="hero">

            <h1>
                Administration
            </h1>

            <p>
                Gestion des utilisateurs FOOTIX
            </p>

        </section>

        <section class="administration">

            <div class="actions">

                <a
                    class="btn-ajouter"
                    href="inscription.php">
                    Ajouter un utilisateur
                </a>

            </div>

            <table class="table-admin">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Pseudo</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Points</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($utilisateurs as $utilisateur): ?>

                        <tr>

                            <td>
                                <?= $utilisateur->getId() ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $utilisateur->getPseudo()
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $utilisateur->getEmail()
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $utilisateur->getRoles()
                                ) ?>
                            </td>

                            <td>
                                <?= $utilisateur->getPoints() ?>
                            </td>

                            <td>

                                <a
                                    class="btn-modifier"
                                    href="modifierUtilisateur.php?id=<?= $utilisateur->getId() ?>">
                                    Modifier
                                </a>

                                <form
                                    method="POST"
                                    class="inline-form">

                                    <input
                                        type="hidden"
                                        name="id_utilisateur"
                                        value="<?= $utilisateur->getId() ?>">

                                    <button
                                        type="submit"
                                        name="supprimer"
                                        class="btn-supprimer">
                                        Supprimer
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </section>

    </main>

</body>

</html>

<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header('Location: connexion.php');
    exit();
}

if ($_SESSION['role'] !== 'admin') {

    http_response_code(403);

    require_once '403.php';

    exit();
}

require_once __DIR__ . '/../classes/DatabaseInterface.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Utilisateur/Utilisateur.php';
require_once __DIR__ . '/../classes/Utilisateur/UtilisateurManager.php';

use FootX\UtilisateurManager;

$utilisateurManager = new UtilisateurManager();

$messageSucces = '';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['supprimer'])
) {

    $utilisateurManager->deleteUtilisateur(
        (int)$_POST['id_utilisateur']
    );

    $messageSucces =
        'Utilisateur supprimé avec succès.';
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
        content="width=device-width, initial-scale=1.0">

    <title>
        FOOTIX - Administration
    </title>

    <link
        rel="stylesheet"
        href="./css/style.css">

    <link
        rel="stylesheet"
        href="./css/administration.css">

</head>

<body>

    <header class="header">
        <a class="logo" href="index.php">
            FOOTIX
        </a>
        <nav>
            <ul>
                <li> <a href="index.php"> Accueil </a> </li>
                <li> <a href="deconnexion.php"> Déconnexion </a> </li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="hero">

            <img
                src="../images/Administration.jpeg"
                alt=""
                class="hero-image">

            <p class="hero-slogan">
                Gérer. Contrôler. Administrer.
            </p>

            <div class="hero-contenu">

                <h1>
                    Administration
                </h1>

                <p>
                    Gestion de tous les utilisateurs inscrits sur FOOTIX.
                </p>

            </div>

        </section>

        <div class="administration-contenu">

            <?php if (!empty($messageSucces)) : ?>

                <div class="message-succes">

                    <?= htmlspecialchars(
                        $messageSucces
                    ) ?>

                </div>

            <?php endif; ?>

            <div class="administration-actions">

                <a
                    class="btn-ajouter"
                    href="inscription.php">
                    Ajouter un utilisateur
                </a>

            </div>

            <table class="administration-tableau">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Points</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($utilisateurs as $utilisateur) : ?>

                        <tr>

                            <td>
                                <?= $utilisateur->getId() ?>
                            </td>

                            <td>

                                <div class="administration-profil">

                                    <span class="profil-avatar">

                                        <?= strtoupper(
                                            substr(
                                                $utilisateur->getPseudo(),
                                                0,
                                                1
                                            )
                                        ) ?>

                                    </span>

                                    <span>

                                        <?= htmlspecialchars(
                                            $utilisateur->getPseudo()
                                        ) ?>

                                    </span>

                                </div>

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

                                <form
                                    method="POST"
                                    onsubmit="return confirm(
                                'Voulez-vous vraiment supprimer cet utilisateur ?'
                            );">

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

        </div>

    </main>

</body>

</html

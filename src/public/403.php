<?php

http_response_code(403);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        FOOTIX - Accès interdit
    </title>

    <link
        rel="stylesheet"
        href="./css/style.css">

    <link
        rel="stylesheet"
        href="./css/403.css">

</head>

<body>

    <main>

        <section class="hero">

            <img
                src="../images/Administration.jpeg"
                alt=""
                class="hero-image">

            <p class="hero-slogan">
                Accès refusé
            </p>

            <div class="hero-contenu">

                <h1>
                    Erreur 403
                </h1>

                <p>
                    Vous n'avez pas les droits nécessaires
                    pour accéder à cette page.
                </p>

                <br>

                <a
                    href="index.php"
                    class="btn-retour">
                    Retour à l'accueil
                </a>

            </div>

        </section>

    </main>

</body>

</html>

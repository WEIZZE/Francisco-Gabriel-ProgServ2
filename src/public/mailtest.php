<?php
require_once __DIR__ . '/../utils/autoloader.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

const MAIL_CONFIGURATION_FILE = __DIR__ . '/../config/mail.ini';

$config = parse_ini_file(MAIL_CONFIGURATION_FILE, true);
if (!$config) {
    throw new Exception("Erreur lors de la lecture du fichier de configuration : " .
        MAIL_CONFIGURATION_FILE);
}

$nom = '';
$email = '';
$sujet = '';
$message = '';
$erreur = '';
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($nom === '' || $email === '' || $sujet === '' || $message === '') {
        $erreur = "Merci de remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } else {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->Port = filter_var($config['port'], FILTER_VALIDATE_INT);
            $mail->SMTPAuth = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
            if ($mail->SMTPAuth) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Username = $config['username'];
                $mail->Password = $config['password'];
            }
            $mail->CharSet = "UTF-8";
            $mail->Encoding = "base64";

            // L'expéditeur reste l'adresse du site ; le visiteur est en "répondre à"
            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addReplyTo($email, $nom);
            $mail->addAddress('info@chorda.ch', 'Admin');

            $nomSecurise = htmlspecialchars($nom);
            $emailSecurise = htmlspecialchars($email);
            $messageSecurise = nl2br(htmlspecialchars($message));

            $mail->isHTML(true);
            $mail->Subject = 'Contact : ' . $sujet;
            $mail->Body = "<p><b>Nom :</b> $nomSecurise</p>"
                . "<p><b>Email :</b> $emailSecurise</p>"
                . "<p><b>Message :</b></p><p>$messageSecurise</p>";
            $mail->AltBody = "Nom : $nom\nEmail : $email\n\n$message";

            $mail->send();
            $succes = true;
            $nom = $email = $sujet = $message = '';
        } catch (Exception $e) {
            $erreur = "Le message n'a pas pu être envoyé. Merci de réessayer plus tard.";
            // En développement, tu peux afficher : $mail->ErrorInfo
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/contact.css">
</head>

<body class="contact">
    <header class="header">
        <a class="logo" href="index.php">Logo</a>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="mailtest.php">Contact</a></li>
            </ul>
        </nav>
        <a href="mailtest.php">Nous écrire</a>
    </header>

    <main>
        <div class="contact-contenu">
            <h1>Contact</h1>

            <?php if ($succes): ?>
                <p class="message message-succes">Merci, votre message a bien été envoyé.</p>
            <?php elseif ($erreur !== ''): ?>
                <p class="message message-erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <form method="post" action="mailtest.php">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

                <label for="sujet">Sujet</label>
                <input type="text" id="sujet" name="sujet" value="<?= htmlspecialchars($sujet) ?>" required>

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" required><?= htmlspecialchars($message) ?></textarea>

                <button type="submit">Envoyer</button>
            </form>
        </div>
    </main>

    <footer class="footer">
        <a class="logo" href="index.php">Logo</a>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="mailtest.php">Contact</a></li>
            </ul>
        </nav>
    </footer>
</body>

</html>

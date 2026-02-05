<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'kocakerim98@gmail.com';
    $mail->Password = 'ygur hqgw lsrs fknl'; // mot de passe d'application Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->CharSet = "utf-8";

    $mail->setFrom('kocakerim98@gmail.com', 'Kerim');
    $mail->addAddress($_POST['email'], 'Webcms');
    $mail->isHTML(true);

    $mail->Subject = "Confirmation d'email";
    $mail->Body = 'Afin de valider votre adresse email, merci de cliquer sur le lien suivant: <a href="http://localhost/webcms/verification.php?token='.$token.'&email='.$_POST['email'].'">Confirmation email</a>';

    $mail->SMTPDebug = 0;

    $mail->send();
    echo "Un mail vous a été envoyé à votre adresse email pour confirmer votre compte!";
} catch (Exception $e) {
    echo "Mail non envoyé. Erreur: {$mail->ErrorInfo}";
}

?>

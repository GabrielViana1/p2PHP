<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
function enviarEmail($destinatario, $assunto, $mensagemHtml) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'luizfelip39090@gmail.com';    
        $mail->Password   = 'twms aane ktbu gfvg';   
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->setFrom('luizfelip39090@gmail.com', 'Sistema de Login');
        $mail->addAddress($destinatario);
        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $mensagemHtml;
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

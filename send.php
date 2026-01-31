<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

function sendEmail($email, $subject, $message) {
    
    $mail = new PHPMailer(true);

    $mail -> isSMTP();
    $mail ->Host = 'smtp.gmail.com';
    $mail -> SMTPAuth = true;
    $mail -> Username = 'your-email@gmail.com';
    $mail -> Password = 'your-app-password-here';
    $mail -> SMTPSecure = 'ssl';
    $mail -> Port = 465;

    $mail -> setFrom('your-email@gmail.com');

    $mail -> addAddress($email);

    $mail -> isHTML(true);

    $mail -> Subject = $subject;
    $mail -> Body = $message;

    $mail -> send();
}
<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once 'config.php';

class Mailer {
    private $mailer;

    public function __construct() {
        $this->mailer = new PHPMailer(true);
        $this->mailer->isSMTP();
        $this->mailer->Host       = 'lektordark2017@gmail.com';
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = 'your-email@gmail.com';
        $this->mailer->Password   = 'your-app-password';
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port       = 587;
        $this->mailer->CharSet    = 'UTF-8';
    }

    public function sendResetPassword($email, $token, $name) {
        $resetLink = "C:\OpenServer\domains\practic\reset.php?token=$token";

        $this->mailer->setFrom('no-reply@laptopparts.ru', 'LaptopParts');
        $this->mailer->addAddress($email, $name);
        $this->mailer->isHTML(true);
        $this->mailer->Subject = 'Восстановление пароля';
        $this->mailer->Body = "
            <h2>Сброс пароля</h2>
            <p>Здраствуйте, $name!</p>
            <p>Перейдите по <a href='$resetLink'>ссылке</a> для сброса пароля.</p>
            <p>Ссылка действительна 1 час.</p>
            ";

            return $this->mailer->send();
    }
}
?>
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class Mailer {
    private const CONFIGURATION_FILE = __DIR__ . '/config/mail.ini';

    private array $config;

    public function __construct() {
        $config = parse_ini_file(self::CONFIGURATION_FILE);

        if ($config === false) {
            throw new Exception("Impossible de lire le fichier de configuration : " . self::CONFIGURATION_FILE);
        }

        $this->config = $config;
    }

    public function send(string $toEmail, string $toName, string $subject, string $htmlBody, string $textBody): bool {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->config['host'];
            $mail->Port = filter_var($this->config['port'], FILTER_VALIDATE_INT);

            $authentication = filter_var($this->config['authentication'], FILTER_VALIDATE_BOOLEAN);
            $mail->SMTPAuth = $authentication;

            if ($authentication) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Username = $this->config['username'];
                $mail->Password = $this->config['password'];
            }

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = $textBody;

            $mail->send();
            return true;
        } catch (PHPMailerException $e) {
            error_log("Erreur d'envoi d'e-mail : " . $mail->ErrorInfo);
            return false;
        }
    }
}

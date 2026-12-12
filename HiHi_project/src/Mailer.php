<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class Mailer {
    private const CONFIGURATION_FILE = __DIR__ . '/config/mail.ini';

    private array $config;

    public function __construct() {
        if (!file_exists(self::CONFIGURATION_FILE)) {
            throw new Exception("Fichier de configuration introuvable : " . self::CONFIGURATION_FILE);
        }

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

    public function sendWelcomeEmail(string $toEmail, string $pseudo, array $t): bool {
        $testUrl = $this->config['site_url'] . '/test.php';
        $safePseudo = htmlspecialchars($pseudo);

        $subject = sprintf($t['email_welcome_subject'], $pseudo);

        $story1 = str_replace('MOTHER', '<strong>MOTHER</strong>', $t['email_welcome_story_1']);

        $htmlBody = '
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #222; line-height: 1.6;">
                <p>' . sprintf($t['email_welcome_hello'], $safePseudo) . '</p>
                <p>' . $t['email_welcome_intro'] . '</p>
                <p>' . $story1 . '</p>
                <p>' . $t['email_welcome_story_2'] . '</p>
                <p><em>' . $t['email_welcome_question'] . '</em></p>
                <p>
                    <a href="' . $testUrl . '"
                       style="display: inline-block; padding: 12px 24px; background: #222; color: #fff; text-decoration: none; border-radius: 6px;">
                        ' . $t['email_welcome_button'] . '
                    </a>
                </p>
                <p>' . $t['email_welcome_goodbye'] . '<br>' . $t['email_welcome_team'] . '</p>
            </div>';

        $textBody =
            sprintf($t['email_welcome_hello'], $pseudo) . "\n\n" .
            $t['email_welcome_intro'] . "\n\n" .
            $t['email_welcome_story_1'] . "\n\n" .
            $t['email_welcome_story_2'] . "\n\n" .
            $t['email_welcome_question'] . "\n\n" .
            $t['email_welcome_button'] . ' : ' . $testUrl . "\n\n" .
            $t['email_welcome_goodbye'] . "\n" .
            $t['email_welcome_team'];

        return $this->send($toEmail, $pseudo, $subject, $htmlBody, $textBody);
    }
}

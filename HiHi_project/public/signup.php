<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
requireGuest();
require_once __DIR__ . '/../src/i18n/i18n.php';
/** @var array $t */

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $pseudo = $_POST["pseudo"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];


    if (empty($pseudo) || strlen($pseudo) < 2 || strlen($pseudo) > 50) {
        $errors[] = $t['error_pseudo_length'];
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = $t['error_email_invalid'];
    }

    if (empty($password) || strlen($password) < 8) {
        $errors[] = $t['error_password_length'];
    }

    if ($password !== $confirmPassword) {
        $errors[] = $t['error_password_match'];
    }


    if (empty($errors)) {
        try {
            $user = new User($pseudo, $email, password_hash($password, PASSWORD_DEFAULT));

            $manager = new UserManager();
            $newId = $manager->add($user);

            try {
                $mailer = new Mailer();
                $mailer->sendWelcomeEmail($email, $pseudo, $t);
            } catch (Exception $e) {
                error_log("E-mail de bienvenue non envoyé : " . $e->getMessage());
            }

            session_regenerate_id(true);
            $_SESSION['user_id'] = $newId;
            $_SESSION['role'] = ROLE_USER;
            header("Location: test.php");
            exit();
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $errors[] = $t['error_already_used'];
            } else {
                $errors[] = $t['error_generic'];
            }
        }
    }
}

$title = $t['signup_title'];
require 'includes/header.php';
?>

<h1><?= $t['signup_title'] ?></h1>

<?php if (!empty($errors)) { ?>
    <ul class="errors">
        <?php foreach ($errors as $error) { ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<form action="signup.php" method="POST">
    <label for="pseudo"><?= $t['label_pseudo'] ?></label>
    <input type="text" id="pseudo" name="pseudo"
        value="<?= htmlspecialchars($pseudo ?? '') ?>" required minlength="2" maxlength="50">

    <label for="email"><?= $t['label_email'] ?></label>
    <input type="email" id="email" name="email"
        value="<?= htmlspecialchars($email ?? '') ?>" required>

    <label for="password"><?= $t['label_password'] ?></label>
    <input type="password" id="password" name="password" required minlength="8">

    <label for="confirm_password"><?= $t['confirm_password'] ?></label>
    <input type="password" id="confirm_password" name="confirm_password" required minlength="8">

    <button type="submit"><?= $t['signup_button'] ?></button>
</form>

<p><?= $t['signup_have_account'] ?> <a href="login.php"><?= $t['nav_login'] ?></a></p>

<?php require 'includes/footer.php'; ?>

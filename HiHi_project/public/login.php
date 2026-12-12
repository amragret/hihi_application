<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
requireGuest();

require_once __DIR__ . '/../src/i18n/i18n.php';
/** @var array $t */

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];


    if (empty($email) || empty($password)) {
        $errors[] = $t['error_fill_all'];
    }

    if (empty($errors)) {
        $manager = new UserManager();
        $user = $manager->findByEmail($email);

        if ($user !== null && password_verify($password, $user->getPassword())) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user->getId();
            $_SESSION['role'] = $user->getRoleId();

            if ($user->hasTakenTest()) {
                header("Location: result.php");
            } else {
                header("Location: test.php");
            }
            exit();
        } else {
            $errors[] = $t['error_wrong_credentials'];
        }
    }
}

$title = $t['nav_login'];
require 'includes/header.php';
?>

<h1><?= $t['nav_login'] ?></h1>

<?php if (!empty($errors)) { ?>
    <ul class="errors">
        <?php foreach ($errors as $error) { ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<form action="login.php" method="POST">
    <label for="email"><?= $t['label_email'] ?></label>
    <input type="email" id="email" name="email"
        value="<?= htmlspecialchars($email ?? '') ?>" required>

    <label for="password"><?= $t['label_password'] ?></label>
    <input type="password" id="password" name="password" required>

    <button type="submit"><?= $t['nav_login'] ?></button>
</form>

<p><?= $t['login_no_account'] ?> <a href="signup.php"><?= $t['nav_signup'] ?></a></p>

<?php require 'includes/footer.php'; ?>

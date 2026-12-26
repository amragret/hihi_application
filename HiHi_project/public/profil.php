<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
requireLogin();

require_once __DIR__ . '/../src/i18n/i18n.php';

/** @var array $t */
/** @var string $language */

$userManager = new UserManager();
$currentUser = $userManager->findById($_SESSION['user_id']);

if ($currentUser === null) {
    header('Location: logout.php');
    exit();
}

$errors = [];
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---------- Modifier pseudo et email ----------
    if ($action === 'infos') {
        $pseudo = trim($_POST['pseudo'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (mb_strlen($pseudo) < 2 || mb_strlen($pseudo) > 50) {
            $errors[] = $t['error_pseudo_length'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = $t['error_email_invalid'];
        }

        // Déjà pris par une autre personne ?
        $existingUser = $userManager->findByPseudo($pseudo);
        if ($existingUser !== null && $existingUser->getId() !== $currentUser->getId()) {
            $errors[] = $t['profile_error_pseudo_taken'];
        }

        $existingUser = $userManager->findByEmail($email);
        if ($existingUser !== null && $existingUser->getId() !== $currentUser->getId()) {
            $errors[] = $t['profile_error_email_taken'];
        }

        if (empty($errors)) {
            $userManager->updateInfos($currentUser->getId(), $pseudo, $email);
            header('Location: profil.php?success=infos');
            exit();
        }
    }

    // ---------- Changer le mot de passe ----------
    if ($action === 'password') {
        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!password_verify($oldPassword, $currentUser->getPassword())) {
            $errors[] = $t['profile_error_old_password'];
        }

        if (mb_strlen($newPassword) < 8) {
            $errors[] = $t['error_password_length'];
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = $t['profile_error_password_match'];
        }

        if (empty($errors)) {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $userManager->updatePassword($currentUser->getId(), $hash);
            header('Location: profil.php?success=password');
            exit();
        }
    }

    // ---------- Supprimer le compte ----------
    if ($action === 'delete') {
        $password = $_POST['delete_password'] ?? '';

        if (!password_verify($password, $currentUser->getPassword())) {
            $errors[] = $t['profile_error_old_password'];
        } else {
            $userManager->delete($currentUser->getId());
            header('Location: logout.php');
            exit();
        }
    }
}

// Message de succès après une redirection
$success = $_GET['success'] ?? '';

// Valeurs du formulaire : celles tapées en cas d'erreur, sinon celles en base
$pseudoValue = $action === 'infos' ? ($_POST['pseudo'] ?? '') : $currentUser->getPseudo();
$emailValue = $action === 'infos' ? ($_POST['email'] ?? '') : $currentUser->getEmail();

// HiHi de l'utilisatrice (si le test est fait)
$hihi = null;
if ($currentUser->hasTakenTest()) {
    $hihiManager = new HihiManager();
    $hihi = $hihiManager->findById($currentUser->getHihiId(), $language);
}

$title = $t['profile_title'];
require 'includes/header.php';
?>

<h1><?= $t['profile_title'] ?></h1>

<?php if ($success === 'infos') { ?>
    <p class="success"><?= $t['profile_success_infos'] ?></p>
<?php } elseif ($success === 'password') { ?>
    <p class="success"><?= $t['profile_success_password'] ?></p>
<?php } ?>

<?php if (!empty($errors)) { ?>
    <ul class="errors">
        <?php foreach ($errors as $error) { ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<!-- Infos du profil -->
<section class="profile-infos">
    <p><strong><?= $t['profile_signup_date'] ?></strong> <?= date('d.m.Y', strtotime($currentUser->getDateInscription())) ?></p>

    <?php if ($hihi !== null) { ?>
        <p><strong><?= $t['profile_hihi'] ?></strong> <?= htmlspecialchars($hihi['nom']) ?> · <?= $t['rank_' . $currentUser->getRang()] ?></p>
    <?php } ?>
</section>

<!-- Modifier pseudo et email -->
<section>
    <h2><?= $t['profile_edit_infos'] ?></h2>

    <form method="post" action="profil.php">
        <input type="hidden" name="action" value="infos">

        <label for="pseudo"><?= $t['profile_pseudo'] ?></label>
        <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($pseudoValue) ?>" required minlength="3" maxlength="50">

        <label for="email"><?= $t['profile_email'] ?></label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($emailValue) ?>" required>

        <button type="submit"><?= $t['profile_save'] ?></button>
    </form>
</section>

<!-- Changer le mot de passe -->
<section>
    <h2><?= $t['profile_edit_password'] ?></h2>

    <form method="post" action="profil.php">
        <input type="hidden" name="action" value="password">

        <label for="old_password"><?= $t['profile_old_password'] ?></label>
        <input type="password" id="old_password" name="old_password" required>

        <label for="new_password"><?= $t['profile_new_password'] ?></label>
        <input type="password" id="new_password" name="new_password" required minlength="8">

        <label for="confirm_password"><?= $t['profile_confirm_password'] ?></label>
        <input type="password" id="confirm_password" name="confirm_password" required minlength="8">

        <button type="submit"><?= $t['profile_save'] ?></button>
    </form>
</section>

<!-- Supprimer le compte -->
<section class="profile-delete">
    <h2><?= $t['profile_delete_title'] ?></h2>
    <p><?= $t['profile_delete_warning'] ?></p>

    <form method="post" action="profil.php">
        <input type="hidden" name="action" value="delete">

        <label for="delete_password"><?= $t['profile_old_password'] ?></label>
        <input type="password" id="delete_password" name="delete_password" required>

        <button type="submit"><?= $t['profile_delete_button'] ?></button>
    </form>
</section>

<?php require 'includes/footer.php'; ?>

<?php

/** @var array $t */
/** @var string $language */

// Utilisatrice connectée, pour adapter le menu.
// Si la page l'a déjà chargée ($currentUser), on la réutilise ;
// sinon (index, login…), on la charge ici.
$navUser = null;

if (isLoggedIn()) {
    $navUser = $currentUser ?? (new UserManager())->findById($_SESSION['user_id']);
}
?>

<!DOCTYPE html>
<html lang="<?= $language ?>">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'HiHi' ?> · HiHi</title>
    <link rel="stylesheet" href="css/style.css">
    <?php foreach ($ogTags ?? [] as $property => $content) { ?>
        <meta property="<?= $property ?>" content="<?= htmlspecialchars($content) ?>">
    <?php } ?>
</head>

<body class="<?= HeureFelee::isActive() ? 'heure-felee' : '' ?>">
    <header>
        <a href="index.php">HiHi</a>
        <nav>
            <?php if ($navUser !== null) { ?>

                <?php if ($navUser->hasTakenTest()) { ?>
                    <a href="dashboard.php"><?= $t['nav_my_hihi'] ?></a>
                    <a href="sororite.php"><?= $t['nav_sorority'] ?></a>
                <?php } else { ?>
                    <a href="test.php"><?= $t['nav_test'] ?></a>
                <?php } ?>

                <a href="profil.php"><?= $t['nav_profile'] ?></a>

                <?php if (isAdmin()) { ?>
                    <a href="admin.php"><?= $t['nav_admin'] ?></a>
                <?php } ?>

                <a href="logout.php"><?= $t['nav_logout'] ?></a>

            <?php } else { ?>

                <a href="login.php"><?= $t['nav_login'] ?></a>
                <a href="signup.php"><?= $t['nav_signup'] ?></a>

            <?php } ?>
        </nav>

        <div class="languages">
            <?php foreach (LANGUAGES as $lang) { ?>
                <?php if ($lang === $language) { ?>
                    <strong><?= strtoupper($lang) ?></strong>
                <?php } else { ?>
                    <a href="change-language.php?lang=<?= $lang ?>"><?= strtoupper($lang) ?></a>
                <?php } ?>
            <?php } ?>
        </div>
    </header>
    <main>

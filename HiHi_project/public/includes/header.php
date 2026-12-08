<?php

/** @var array $t */
/** @var string $language */
?>

<!DOCTYPE html>
<html lang="<?= $language ?>">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'HiHi' ?> · HiHi</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <a href="index.php">HiHi</a>
        <nav>
            <?php if (isset($_SESSION['user_id'])) { ?>
                <a href="result.php"><?= $t['nav_my_hihi'] ?></a>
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

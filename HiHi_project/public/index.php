<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';
/** @var array $t */

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$title = $t['home_title'];
require 'includes/header.php';
?>

<h1><?= $t['home_heading'] ?></h1>
<p><?= $t['home_intro'] ?></p>

<?php if (isLoggedIn()) { ?>
    <a href="test.php"><?= $t['home_cta_test'] ?></a>
<?php } else { ?>
    <a href="signup.php"><?= $t['home_cta'] ?></a>
<?php } ?>

<?php require 'includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';
/** @var array $t */

$title = $t['home_title'];
require 'includes/header.php';
?>

<h1><?= $t['home_heading'] ?></h1>
<p><?= $t['home_intro'] ?></p>
<a href="signup.php"><?= $t['home_cta'] ?></a>

<?php require 'includes/footer.php'; ?>

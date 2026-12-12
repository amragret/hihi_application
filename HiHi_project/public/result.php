<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
requireLogin();

require_once __DIR__ . '/../src/i18n/i18n.php';
/** @var array $t */

// Autorisation : pas de résultat sans avoir fait le test
$userManager = new UserManager();
$currentUser = $userManager->findById($_SESSION['user_id']);

if ($currentUser === null) {
    header('Location: logout.php');
    exit();
}

if (!$currentUser->hasTakenTest()) {
    header('Location: test.php');
    exit();
}

var_dump($_SESSION);

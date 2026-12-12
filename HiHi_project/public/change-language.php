<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

$newLanguage = $_GET['lang'] ?? DEFAULT_LANGUAGE;

if (in_array($newLanguage, LANGUAGES)) {
    setcookie(
        'language',
        $newLanguage,
        time() + (30 * 24 * 60 * 60),
        "/"
    );
}

header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit();

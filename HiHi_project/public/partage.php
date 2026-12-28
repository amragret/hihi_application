<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/url.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

/** @var array $t */
/** @var string $language */

// Page publique : pas de requireLogin()

$code = $_GET['code'] ?? '';

$userManager = new UserManager();
$sharedUser = $code !== '' ? $userManager->findByCodePartage($code) : null;

$hihi = null;
if ($sharedUser !== null && $sharedUser->hasTakenTest()) {
    $hihiManager = new HihiManager();
    $hihi = $hihiManager->findById($sharedUser->getHihiId(), $language);
}

// Code inconnu : page « introuvable »
if ($hihi === null) {
    http_response_code(404);

    $title = $t['share_not_found_title'];
    require 'includes/header.php';
?>

    <h1><?= $t['share_not_found_title'] ?></h1>
    <p><?= $t['share_not_found_text'] ?></p>
    <a href="index.php" class="button"><?= $t['share_cta'] ?></a>

<?php
    require 'includes/footer.php';
    exit();
}

// Phrase d'accroche, par exemple « Bebe a rejoint la sororité de Pizkë »
$headline = sprintf($t['share_headline'], $sharedUser->getPseudo(), $hihi['nom']);
$image = $hihi['carte'] ?? $hihi['image'];

// Balises d'aperçu pour les réseaux sociaux
$ogTags = [
    'og:type'        => 'website',
    'og:title'       => $headline,
    'og:description' => $hihi['traits'] . ' · ' . $t['share_og_description'],
    'og:image'       => siteUrl() . '/' . $image,
    'og:url'         => siteUrl() . '/partage.php?code=' . urlencode($code),
];

$title = $headline;
require 'includes/header.php';
?>

<section class="share">
    <h1><?= htmlspecialchars($headline) ?></h1>

    <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($hihi['nom']) ?>">

    <p class="hihi-trait"><?= htmlspecialchars($hihi['traits']) ?></p>
    <p><?= nl2br(htmlspecialchars($hihi['description'])) ?></p>

    <a href="index.php" class="button"><?= $t['share_cta'] ?></a>
</section>

<?php require 'includes/footer.php'; ?>

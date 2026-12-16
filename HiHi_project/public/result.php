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


if (!$currentUser->hasTakenTest()) {
    header('Location: test.php');
    exit();
}


if ($currentUser->hasSeenRevelation()) {
    header('Location: dashboard.php');
    exit();
}

$hihiManager = new HihiManager();
$hihi = $hihiManager->findById($currentUser->getHihiId(), $language);


$userManager->markRevelationSeen($currentUser->getId());

$title = $t['revelation_title'];
require 'includes/header.php';
?>

<section class="revelation">
    <p class="revelation-label"><?= $t['revelation_label'] ?></p>

    <img src="<?= htmlspecialchars($hihi['image']) ?>" alt="<?= htmlspecialchars($hihi['nom']) ?>">

    <h1><?= htmlspecialchars($hihi['nom']) ?></h1>
    <p><?= $t['revelation_welcome'] ?></p>

    <a href="dashboard.php" class="button"><?= $t['revelation_button'] ?></a>
</section>

<?php require 'includes/footer.php'; ?>

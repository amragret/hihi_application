<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/url.php';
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

// Pas de dashboard sans avoir fait le test
if (!$currentUser->hasTakenTest()) {
    header('Location: test.php');
    exit();
}

// La révélation doit être vue avant le dashboard
if (!$currentUser->hasSeenRevelation()) {
    header('Location: result.php');
    exit();
}

$hihiManager = new HihiManager();
$hihi = $hihiManager->findById($currentUser->getHihiId(), $language);

$heureFelee = HeureFelee::isActive();

// Date d'entrée dans la sororité, au format suisse
$memberSince = date('d.m.Y', strtotime($currentUser->getDateAttribution()));

$shareUrl = siteUrl() . '/partage.php?code=' . urlencode($currentUser->getCodePartage());

$title = $t['dashboard_title'];
require 'includes/header.php';
?>

<?php if ($heureFelee) { ?>

    <!-- Heure Fêlée : uniquement la description sombre -->
    <section class="dashboard-sombre">
        <p><?= nl2br(htmlspecialchars($hihi['description_sombre'] ?? '')) ?></p>
    </section>

<?php } else { ?>

    <h1><?= $t['dashboard_title'] ?></h1>

    <section class="dashboard-hihi">
        <h2><?= htmlspecialchars($hihi['nom']) ?></h2>

        <?php if ($hihi['traits'] !== null) { ?>
            <p class="hihi-trait"><?= htmlspecialchars($hihi['traits']) ?></p>
        <?php } ?>

        <p><?= $t['dashboard_member_since'] ?> <?= $memberSince ?></p>

        <img src="<?= htmlspecialchars($hihi['image']) ?>" alt="<?= htmlspecialchars($hihi['nom']) ?>">

        <div class="dashboard-texts">
            <article>
                <h3><?= $t['dashboard_description'] ?></h3>
                <p><?= nl2br(htmlspecialchars($hihi['description'])) ?></p>
            </article>

            <?php if ($hihi['mythologie'] !== null) { ?>
                <article>
                    <h3><?= $t['dashboard_mythology'] ?></h3>
                    <p><?= nl2br(htmlspecialchars($hihi['mythologie'])) ?></p>
                </article>
            <?php } ?>
        </div>

        <?php if ($hihi['specificites'] !== null) { ?>
            <h3><?= $t['dashboard_specificities'] ?></h3>

            <div class="dashboard-specificities">
                <?php foreach (explode(', ', $hihi['specificites']) as $specificite) { ?>
                    <div class="specificity">
                        <p><?= htmlspecialchars($specificite) ?></p>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </section>

    <?php if ($hihi['carte'] !== null) { ?>
        <section class="dashboard-card">
            <h2><?= $t['dashboard_card'] ?></h2>

            <img src="<?= htmlspecialchars($hihi['carte']) ?>" alt="<?= $t['dashboard_card'] ?> <?= htmlspecialchars($hihi['nom']) ?>">

            <a href="<?= htmlspecialchars($hihi['carte']) ?>" download class="button">
                <?= $t['dashboard_download'] ?>
            </a>

            <label for="share_url"><?= $t['dashboard_share_label'] ?></label>
            <input type="text" id="share_url" value="<?= htmlspecialchars($shareUrl) ?>" readonly>

            <a href="<?= htmlspecialchars($shareUrl) ?>" target="_blank"><?= $t['dashboard_share_preview'] ?></a>
        </section>
    <?php } ?>

<?php } ?>

<?php require 'includes/footer.php'; ?>

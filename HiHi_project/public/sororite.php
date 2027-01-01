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

if (!$currentUser->hasSeenRevelation()) {
    header('Location: result.php');
    exit();
}

$heureFelee = HeureFelee::isActive();

$sisters = [];
$page = 1;
$totalPages = 1;

// Pendant l'Heure Fêlée, on ne charge pas les sœurs
if (!$heureFelee) {
    $perPage = 10;
    $totalSisters = $userManager->countByHihi($currentUser->getHihiId());
    $totalPages = max(1, (int) ceil($totalSisters / $perPage));

    $page = (int) ($_GET['page'] ?? 1);

    if ($page < 1) {
        $page = 1;
    }

    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $perPage;
    $sisters = $userManager->findByHihi($currentUser->getHihiId(), $perPage, $offset);
}

$title = $t['sorority_title'];
require 'includes/header.php';
?>

<h1><?= $t['sorority_title'] ?></h1>

<?php if ($heureFelee) { ?>

    <p class="message-heure-felee"><?= $t['cracked_sorority_closed'] ?></p>

<?php } else { ?>

    <table class="sorority">
        <thead>
            <tr>
                <th><?= $t['sorority_pseudo'] ?></th>
                <th><?= $t['sorority_since'] ?></th>
                <th><?= $t['sorority_rank'] ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sisters as $sister) { ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($sister->getPseudo()) ?>
                        <?php if ($sister->getId() === $currentUser->getId()) { ?>
                            <?= $t['sorority_you'] ?>
                        <?php } ?>
                    </td>
                    <td><?= date('d.m.Y', strtotime($sister->getDateAttribution())) ?></td>
                    <td><?= $t['rank_' . $sister->getRang()] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <nav class="pagination">
        <?php if ($page > 1) { ?>
            <a href="sororite.php?page=<?= $page - 1 ?>" class="button">&laquo;</a>
        <?php } ?>

        <span><?= $page ?> / <?= $totalPages ?></span>

        <?php if ($page < $totalPages) { ?>
            <a href="sororite.php?page=<?= $page + 1 ?>" class="button">&raquo;</a>
        <?php } ?>
    </nav>

<?php } ?>

<?php require 'includes/footer.php'; ?>

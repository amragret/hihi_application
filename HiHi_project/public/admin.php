<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once '../src/auth.php';
requireAdmin();

require_once '../src/i18n/i18n.php';
require_once '../src/UserManager.php';
/** @var array $t */

$userManager = new UserManager();
$users = $userManager->findAll();

$title = $t['admin_title'];
require 'includes/header.php';
?>

<h1><?= $t['admin_title'] ?></h1>

<table>
    <thead>
        <tr>
            <th><?= $t['label_pseudo'] ?></th>
            <th><?= $t['label_email'] ?></th>
            <th><?= $t['admin_role'] ?></th>
            <th><?= $t['admin_test_done'] ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user) { ?>
            <tr>
                <td><?= htmlspecialchars($user->getPseudo()) ?></td>
                <td><?= htmlspecialchars($user->getEmail()) ?></td>
                <td><?= $user->getRoleId() === ROLE_ADMIN ? $t['role_admin'] : $t['role_user'] ?></td>
                <td><?= $user->hasTakenTest() ? $t['yes'] : $t['no'] ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php require 'includes/footer.php'; ?>

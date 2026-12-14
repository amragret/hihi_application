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

if ($currentUser->hasTakenTest()) {
    header('Location: result.php');
    exit();
}

$matrixOrder = 9;

$questionManager = new QuestionManager();
$questions = $questionManager->findAll($language);

$hihiManager = new HihiManager();

$userId = $_SESSION['user_id'];
$answers = $_SESSION['test_answers'][$userId] ?? [];
$tiedHihiIds = $_SESSION['test_tie'][$userId] ?? [];


function finishTest(UserManager $userManager, int $userId, int $hihiId): void {
    $userManager->saveHihi($userId, $hihiId);

    unset($_SESSION['test_answers'][$userId]);
    unset($_SESSION['test_tie'][$userId]);

    header('Location: result.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST['tie_hihi_id'])) {
        $chosenHihiId = (int) $_POST['tie_hihi_id'];

        if (in_array($chosenHihiId, $tiedHihiIds, true)) {
            finishTest($userManager, $userId, $chosenHihiId);
        }

        header('Location: test.php');
        exit();
    }

    $questionId = (int) ($_POST['question_id'] ?? 0);
    $choiceId = (int) ($_POST['choice_id'] ?? 0);

    $quadrant = null;
    $x = $_POST['matrix_x'] ?? '';
    $y = $_POST['matrix_y'] ?? '';

    if ($x !== '' && $y !== '') {
        $x = (int) $x;
        $y = (int) $y;

        if ($y < 50) {
            $quadrant = 1;
        } else {
            $quadrant = 3;
        }

        if ($x >= 50) {
            $quadrant = $quadrant + 1;
        }
    }

    foreach ($questions as $question) {
        if ((int) $question['id_question'] === $questionId) {
            foreach ($question['choices'] as $choice) {
                $isClickedChoice = (int) $choice['id_choix'] === $choiceId;
                $isMatrixChoice = $quadrant !== null && (int) $choice['ordre'] === $quadrant;

                if ($isClickedChoice || $isMatrixChoice) {
                    $answers[$questionId] = (int) $choice['id_choix'];
                }
            }
        }
    }

    $_SESSION['test_answers'][$userId] = $answers;

    if (count($answers) === count($questions)) {
        $scores = $hihiManager->computeScores($answers);
        $leaders = $hihiManager->findLeaders($scores);

        if (count($leaders) === 1) {
            finishTest($userManager, $userId, $leaders[0]);
        }

        $_SESSION['test_tie'][$userId] = $leaders;
    }

    header('Location: test.php');
    exit();
}

$currentQuestion = null;
foreach ($questions as $question) {
    if (!isset($answers[$question['id_question']])) {
        $currentQuestion = $question;
        break;
    }
}

$title = $t['test_title'];
require 'includes/header.php';
?>

<h1><?= $t['test_title'] ?></h1>

<?php if (!empty($tiedHihiIds)) { ?>

    <?php $numbers = $hihiManager->findNumbers($tiedHihiIds); ?>

    <h2><?= $t['tie_title'] ?></h2>
    <p><?= $t['tie_hint'] ?></p>

    <form method="post" action="test.php">
        <?php foreach ($numbers as $hihi) { ?>
            <button type="submit" name="tie_hihi_id" value="<?= $hihi['id_hihi'] ?>" class="tie-number">
                <?= $hihi['chiffre'] ?>
            </button>
        <?php } ?>
    </form>

<?php } elseif ($currentQuestion !== null) { ?>

    <p><?= $t['test_question'] ?> <?= $currentQuestion['ordre'] ?> / <?= count($questions) ?></p>

    <form method="post" action="test.php">
        <input type="hidden" name="question_id" value="<?= $currentQuestion['id_question'] ?>">

        <h2><?= htmlspecialchars($currentQuestion['text']) ?></h2>

        <?php if ((int) $currentQuestion['ordre'] === $matrixOrder) { ?>

            <p><?= $t['matrix_hint'] ?></p>

            <div class="matrix" id="matrix">
                <span class="label label-top"><?= $t['matrix_order'] ?></span>
                <span class="label label-bottom"><?= $t['matrix_chaos'] ?></span>
                <span class="label label-left"><?= $t['matrix_gay'] ?></span>
                <span class="label label-right"><?= $t['matrix_straight'] ?></span>
                <div class="dot" id="dot"></div>
            </div>

            <input type="hidden" name="matrix_x" id="matrix_x">
            <input type="hidden" name="matrix_y" id="matrix_y">

            <button type="submit" id="matrix_submit" disabled><?= $t['matrix_submit'] ?></button>

            <script src="js/matrix.js"></script>

        <?php } else { ?>

            <?php foreach ($currentQuestion['choices'] as $choice) { ?>
                <button type="submit" name="choice_id" value="<?= $choice['id_choix'] ?>">
                    <?= htmlspecialchars($choice['text']) ?>
                </button>
            <?php } ?>

        <?php } ?>
    </form>

<?php } ?>

<?php require 'includes/footer.php'; ?>

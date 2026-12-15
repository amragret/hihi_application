<?php
require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/auth.php';
requireLogin();

require_once __DIR__ . '/../src/i18n/i18n.php';

/** @var array $t */
/** @var string $language */

// Autorisation : le test ne peut être fait qu'une seule fois
$userManager = new UserManager();
$currentUser = $userManager->findById($_SESSION['user_id']);

if ($currentUser === null) {
    // Le compte n'existe plus en base : on ferme la session
    header('Location: logout.php');
    exit();
}

if ($currentUser->hasTakenTest()) {
    header('Location: result.php');
    exit();
}

// Numéro (ordre) de la question affichée en matrice
$matrixOrder = 9;

$questionManager = new QuestionManager();
$questions = $questionManager->findAll($language);

$userId = $_SESSION['user_id'];
$answers = $_SESSION['test_answers'][$userId] ?? [];

// Test terminé : calcul du résultat
$tieNumbers = [];
$isFinished = count($answers) === count($questions);

if ($isFinished) {
    $hihiManager = new HihiManager();
    $scores = $hihiManager->computeScores($answers);
    $leaders = $hihiManager->findLeaders($scores);

    $chosenHihiId = null;

    if (count($leaders) === 1) {
        // Une seule gagnante : attribution directe
        $chosenHihiId = $leaders[0];
    } elseif (isset($_POST['tie_hihi_id'])) {
        // Égalité : la HiHi choisie doit faire partie des ex-aequo
        $tieHihiId = (int) $_POST['tie_hihi_id'];

        if (in_array($tieHihiId, $leaders, true)) {
            $chosenHihiId = $tieHihiId;
        }
    }

    if ($chosenHihiId !== null) {
        $userManager->saveHihi($userId, $chosenHihiId);
        unset($_SESSION['test_answers'][$userId]);

        header('Location: result.php');
        exit();
    }

    // Toujours là = égalité : on prépare les chiffres à afficher
    $tieNumbers = $hihiManager->findNumbers($leaders);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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

<?php if ($currentQuestion !== null) { ?>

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

<?php } else { ?>

    <h2><?= $t['tie_title'] ?></h2>
    <p><?= $t['tie_hint'] ?></p>

    <form method="post" action="test.php">
        <?php foreach ($tieNumbers as $number) { ?>
            <button type="submit" name="tie_hihi_id" value="<?= $number['id_hihi'] ?>">
                <?= $number['chiffre'] ?>
            </button>
        <?php } ?>
    </form>

<?php } ?>

<?php require 'includes/footer.php'; ?>

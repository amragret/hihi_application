<?php
session_start();
require_once '../src/i18n/i18n.php';
require_once '../src/QuestionManager.php';
/** @var array $t */
/** @var string $language */

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$questionManager = new QuestionManager();
$questions = $questionManager->findAll($language);

// Réponses déjà données : [id_question => id_choix]
$answers = $_SESSION['test_answers'] ?? [];

// Un choix a été cliqué : on l'enregistre
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $questionId = (int) ($_POST['question_id'] ?? 0);
    $choiceId = (int) ($_POST['choice_id'] ?? 0);

    // Vérifie que ce choix appartient bien à cette question
    foreach ($questions as $question) {
        if ((int) $question['id_question'] === $questionId) {
            foreach ($question['choices'] as $choice) {
                if ((int) $choice['id_choix'] === $choiceId) {
                    $answers[$questionId] = $choiceId;
                }
            }
        }
    }

    $_SESSION['test_answers'] = $answers;

    header('Location: test.php');
    exit();
}

// Cherche la première question sans réponse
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

        <?php foreach ($currentQuestion['choices'] as $choice) { ?>
            <button type="submit" name="choice_id" value="<?= $choice['id_choix'] ?>">
                <?= htmlspecialchars($choice['text']) ?>
            </button>
        <?php } ?>
    </form>

<?php } else { ?>

    <!-- Provisoire : à l'étape 3, on calculera la HiHi ici -->
    <p><?= $t['test_finished'] ?></p>
    <?php var_dump($answers); ?>

<?php } ?>

<?php require 'includes/footer.php'; ?>

<?php
require_once __DIR__ . '/Database.php';

class QuestionManager {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function findAll(string $language): array {
        $questionColumn = ($language === 'en') ? 'texte_en' : 'texte';
        $choiceColumn = ($language === 'en') ? 'libelle_en' : 'libelle';

        $sql = "SELECT id_question, ordre, $questionColumn AS text
                FROM question
                ORDER BY ordre";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $questions = $stmt->fetchAll();

        foreach ($questions as $index => $question) {
            $questions[$index]['choices'] = $this->findChoices($question['id_question'], $choiceColumn);
        }

        return $questions;
    }

    private function findChoices(int $questionId, string $choiceColumn): array {
        $sql = "SELECT id_choix, ordre, $choiceColumn AS text
                FROM choix
                WHERE id_question = :id
                ORDER BY ordre";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $questionId);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}

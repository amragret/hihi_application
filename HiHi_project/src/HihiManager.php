<?php

class HihiManager {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function computeScores(array $choiceIds): array {
        $sql = "SELECT id_hihi, point FROM calcul WHERE id_choix = :id";
        $stmt = $this->pdo->prepare($sql);

        $scores = [];

        foreach ($choiceIds as $choiceId) {
            $stmt->bindValue(':id', $choiceId);
            $stmt->execute();

            while ($data = $stmt->fetch()) {
                $hihiId = (int) $data['id_hihi'];
                $scores[$hihiId] = ($scores[$hihiId] ?? 0) + (int) $data['point'];
            }
        }

        return $scores;
    }

    public function findLeaders(array $scores): array {
        if (empty($scores)) {
            return [];
        }

        $maxScore = max($scores);
        $leaders = [];

        foreach ($scores as $hihiId => $score) {
            if ($score === $maxScore) {
                $leaders[] = $hihiId;
            }
        }

        return $leaders;
    }

    public function findNumbers(array $hihiIds): array {
        $sql = "SELECT id_hihi, chiffre FROM hihi ORDER BY chiffre";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $numbers = [];

        while ($data = $stmt->fetch()) {
            if (in_array((int) $data['id_hihi'], $hihiIds, true)) {
                $numbers[] = $data;
            }
        }

        return $numbers;
    }
}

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
    public function findById(int $id, string $language): ?array {
        $sql = "SELECT * FROM hihi WHERE id_hihi = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        $suffix = $language === 'en' ? '_en' : '';

        return [
            'id'          => (int) $data['id_hihi'],
            'nom'         => $data['nom'],
            'image'       => $data['image'],
            'carte'       => $data['carte'],
            'chiffre'     => (int) $data['chiffre'],
            'description' => $data['description' . $suffix] ?? $data['description'],
            'mythologie'  => $data['mythologie' . $suffix] ?? $data['mythologie'],
            'traits'      => $data['traits' . $suffix] ?? $data['traits'],
            'specificites' => $data['specificites' . $suffix] ?? $data['specificites'],
            'description_sombre' => $data['description_sombre' . $suffix] ?? $data['description_sombre'],
        ];
    }
}

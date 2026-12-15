<?php

class UserManager {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function add(User $user): int {
        $sql = "INSERT INTO utilisateur (
            pseudo,
            email,
            mot_de_passe
        ) VALUES (
            :pseudo,
            :email,
            :password
        )";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':pseudo', $user->getPseudo());
        $stmt->bindValue(':email', $user->getEmail());
        $stmt->bindValue(':password', $user->getPassword());

        $stmt->execute();

        return $this->pdo->lastInsertId();
    }

    public function findByEmail(string $email): ?User {
        $sql = "SELECT * FROM utilisateur WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return new User(
            $data['pseudo'],
            $data['email'],
            $data['mot_de_passe'],
            $data['id_utilisateur'],
            $data['id_role'],
            $data['id_hihi']
        );
    }

    public function findById(int $id): ?User {
        $sql = "SELECT * FROM utilisateur WHERE id_utilisateur = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return new User(
            $data['pseudo'],
            $data['email'],
            $data['mot_de_passe'],
            $data['id_utilisateur'],
            $data['id_role'],
            $data['id_hihi']
        );
    }

    public function saveHihi(int $userId, int $hihiId): void {
        $codePartage = bin2hex(random_bytes(8));

        $sql = "UPDATE utilisateur
                SET id_hihi = :hihi_id,
                    date_attribution = NOW(),
                    code_partage = :code_partage
                WHERE id_utilisateur = :user_id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':hihi_id', $hihiId);
        $stmt->bindValue(':code_partage', $codePartage);
        $stmt->bindValue(':user_id', $userId);

        $stmt->execute();
    }

    public function markRevelationSeen(int $userId): void {
        $sql = "UPDATE utilisateur
                SET revelation_vue = 1
                WHERE id_utilisateur = :user_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
    }

    public function findAll(): array {
        $sql = "SELECT * FROM utilisateur ORDER BY pseudo";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $users = [];

        while ($data = $stmt->fetch()) {
            $users[] = new User(
                $data['pseudo'],
                $data['email'],
                $data['mot_de_passe'],
                $data['id_utilisateur'],
                $data['id_role'],
                $data['id_hihi']
            );
        }

        return $users;
    }
}

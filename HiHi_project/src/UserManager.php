<?php

class UserManager {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    // Transforme une ligne de la table utilisateur en objet User
    private function createUser(array $data): User {
        return new User(
            $data['pseudo'],
            $data['email'],
            $data['mot_de_passe'],
            $data['id_utilisateur'],
            $data['id_role'],
            $data['id_hihi'],
            $data['date_inscription'],
            $data['date_attribution'],
            $data['code_partage'],
            (bool) $data['revelation_vue']
        );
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

        return $this->createUser($data);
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

        return $this->createUser($data);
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
            $users[] = $this->createUser($data);
        }

        return $users;
    }

    public function findByHihi(int $hihiId, int $limit, int $offset): array {
        $sql = "SELECT * FROM utilisateur
                WHERE id_hihi = :hihi_id
                ORDER BY date_attribution ASC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':hihi_id', $hihiId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $users = [];

        while ($data = $stmt->fetch()) {
            $users[] = $this->createUser($data);
        }

        return $users;
    }

    public function countByHihi(int $hihiId): int {
        $sql = "SELECT COUNT(*) FROM utilisateur WHERE id_hihi = :hihi_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':hihi_id', $hihiId, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function findByPseudo(string $pseudo): ?User {
        $sql = "SELECT * FROM utilisateur WHERE pseudo = :pseudo";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':pseudo', $pseudo);
        $stmt->execute();

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return $this->createUser($data);
    }

    public function updateInfos(int $userId, string $pseudo, string $email): void {
        $sql = "UPDATE utilisateur
                SET pseudo = :pseudo, email = :email
                WHERE id_utilisateur = :user_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':pseudo', $pseudo);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
    }

    public function updatePassword(int $userId, string $passwordHash): void {
        $sql = "UPDATE utilisateur
                SET mot_de_passe = :password
                WHERE id_utilisateur = :user_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':password', $passwordHash);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
    }

    public function delete(int $userId): void {
        $sql = "DELETE FROM utilisateur WHERE id_utilisateur = :user_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
    }

    public function findByCodePartage(string $code): ?User {
        $sql = "SELECT * FROM utilisateur WHERE code_partage = :code";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':code', $code);
        $stmt->execute();

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return $this->createUser($data);
    }
}

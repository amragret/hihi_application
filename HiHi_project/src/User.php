<?php

class User {
    private ?int $id;
    private string $pseudo;
    private string $email;
    private string $password;
    private int $roleId;
    private ?int $hihiId;
    private ?string $dateInscription;
    private ?string $dateAttribution;
    private ?string $codePartage;
    private bool $revelationVue;

    public function __construct(
        string $pseudo,
        string $email,
        string $password,
        ?int $id = null,
        int $roleId = 1,
        ?int $hihiId = null,
        ?string $dateInscription = null,
        ?string $dateAttribution = null,
        ?string $codePartage = null,
        bool $revelationVue = false
    ) {
        $this->pseudo = $pseudo;
        $this->email = $email;
        $this->password = $password;
        $this->id = $id;
        $this->roleId = $roleId;
        $this->hihiId = $hihiId;
        $this->dateInscription = $dateInscription;
        $this->dateAttribution = $dateAttribution;
        $this->codePartage = $codePartage;
        $this->revelationVue = $revelationVue;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getPseudo(): string {
        return $this->pseudo;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function getRoleId(): int {
        return $this->roleId;
    }

    public function getHihiId(): ?int {
        return $this->hihiId;
    }

    public function getDateInscription(): ?string {
        return $this->dateInscription;
    }

    public function getDateAttribution(): ?string {
        return $this->dateAttribution;
    }

    public function getCodePartage(): ?string {
        return $this->codePartage;
    }

    public function hasTakenTest(): bool {
        return $this->hihiId !== null;
    }

    public function hasSeenRevelation(): bool {
        return $this->revelationVue;
    }

    public function getRang(): string {
        $attribution = new DateTime($this->dateAttribution);
        $days = $attribution->diff(new DateTime())->days;

        if ($days < 30) {
            return 'initiee';
        }

        if ($days < 90) {
            return 'eveillee';
        }

        if ($days < 365) {
            return 'ancienne';
        }

        return 'gardienne';
    }
}

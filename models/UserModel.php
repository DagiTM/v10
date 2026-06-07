<?php

class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE mail = :mail LIMIT 1");
        $stmt->execute(['mail' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByToken(string $token): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE token = :token LIMIT 1");
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $email, string $password, string $token): int
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("
            INSERT INTO users (name, mail, password, privilege, token, verified)
            VALUES (:name, :mail, :password, 'user', :token, 0)
        ");
        $stmt->execute([
            'name'     => $name,
            'mail'     => $email,
            'password' => $hash,
            'token'    => $token,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function verify(string $token): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE users SET verified = 1, token = NULL WHERE token = :token
        ");
        $stmt->execute(['token' => $token]);
        return $stmt->rowCount() > 0;
    }

    public function updateName(int $id, string $name): void
    {
        $stmt = $this->pdo->prepare("UPDATE users SET name = :name WHERE id = :id");
        $stmt->execute(['name' => $name, 'id' => $id]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
        $stmt->execute(['password' => $hash, 'id' => $id]);
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT id, name, mail, privilege, verified FROM users ORDER BY id ASC")
            ->fetchAll();
    }

    public function updatePrivilege(int $id, string $privilege): void
    {
        $stmt = $this->pdo->prepare("UPDATE users SET privilege = :privilege WHERE id = :id");
        $stmt->execute(['privilege' => $privilege, 'id' => $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}

<?php
declare(strict_types=1);

namespace Classes;

use PDO;

class User
{
    private PDO $db;
    private int $id;
    private string $username;
    private string $email;
    private string $password;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function register(string $username, string $email, string $password): bool
    {
        // Validácia vstupu
        if (empty($username) || empty($email) || empty($password)) {
            return false;
        }

        // Kontrola či existuje používateľ
        if ($this->userExists($username, $email)) {
            return false;
        }

        // Hashovanie hesla s BCRYPT
        $hashed_password = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        try {
            $query = "INSERT INTO users (username, email, password, created_at) 
                     VALUES (:username, :email, :password, NOW())";
            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            return true;
        } catch (\PDOException $e) {
            error_log('Registration error: ' . $e->getMessage());
            return false;
        }
    }

    public function login(string $username, string $password): bool
    {
        try {
            $query = "SELECT id, username, password FROM users WHERE username = :username LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':username' => $username]);

            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $this->id = (int)$user['id'];
                $this->username = $user['username'];
                return true;
            }

            return false;
        } catch (\PDOException $e) {
            error_log('Login error: ' . $e->getMessage());
            return false;
        }
    }

    public function userExists(string $username, string $email): bool
    {
        try {
            $query = "SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':username' => $username,
                ':email' => $email
            ]);

            return $stmt->rowCount() > 0;
        } catch (\PDOException $e) {
            error_log('Check user error: ' . $e->getMessage());
            return false;
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }
}

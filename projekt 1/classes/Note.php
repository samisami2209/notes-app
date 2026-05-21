<?php
declare(strict_types=1);

namespace Classes;

use PDO;

class Note
{
    private PDO $db;
    private int $id;
    private int $user_id;
    private string $title;
    private string $content;
    private string $created_at;
    private string $updated_at;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // CREATE - Vytvoriť novú poznámku
    public function create(int $user_id, string $title, string $content): bool
    {
        if (empty($title) || empty($content)) {
            return false;
        }

        try {
            $query = "INSERT INTO notes (user_id, title, content, created_at, updated_at) 
                     VALUES (:user_id, :title, :content, NOW(), NOW())";
            $stmt = $this->db->prepare($query);

            return $stmt->execute([
                ':user_id' => $user_id,
                ':title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
                ':content' => htmlspecialchars($content, ENT_QUOTES, 'UTF-8')
            ]);
        } catch (\PDOException $e) {
            error_log('Create note error: ' . $e->getMessage());
            return false;
        }
    }

    // READ - Získať všetky poznámky používateľa
    public function getNotesByUser(int $user_id): array
    {
        try {
            $query = "SELECT id, title, content, created_at, updated_at FROM notes 
                     WHERE user_id = :user_id ORDER BY updated_at DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':user_id' => $user_id]);

            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log('Get notes error: ' . $e->getMessage());
            return [];
        }
    }

    // READ - Získať jednotlivú poznámku
    public function getNoteById(int $id, int $user_id): ?array
    {
        try {
            $query = "SELECT id, title, content, created_at, updated_at FROM notes 
                     WHERE id = :id AND user_id = :user_id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':id' => $id,
                ':user_id' => $user_id
            ]);

            $result = $stmt->fetch();
            return $result ?: null;
        } catch (\PDOException $e) {
            error_log('Get note error: ' . $e->getMessage());
            return null;
        }
    }

    // UPDATE - Upraviť poznámku
    public function update(int $id, int $user_id, string $title, string $content): bool
    {
        if (empty($title) || empty($content)) {
            return false;
        }

        try {
            $query = "UPDATE notes SET title = :title, content = :content, updated_at = NOW() 
                     WHERE id = :id AND user_id = :user_id";
            $stmt = $this->db->prepare($query);

            return $stmt->execute([
                ':id' => $id,
                ':user_id' => $user_id,
                ':title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
                ':content' => htmlspecialchars($content, ENT_QUOTES, 'UTF-8')
            ]);
        } catch (\PDOException $e) {
            error_log('Update note error: ' . $e->getMessage());
            return false;
        }
    }

    // DELETE - Vymazať poznámku
    public function delete(int $id, int $user_id): bool
    {
        try {
            $query = "DELETE FROM notes WHERE id = :id AND user_id = :user_id";
            $stmt = $this->db->prepare($query);

            return $stmt->execute([
                ':id' => $id,
                ':user_id' => $user_id
            ]);
        } catch (\PDOException $e) {
            error_log('Delete note error: ' . $e->getMessage());
            return false;
        }
    }

    // Gettery a settery
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function setUserId(int $user_id): void
    {
        $this->user_id = $user_id;
    }

    public function getUserId(): int
    {
        return $this->user_id ?? 0;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getTitle(): string
    {
        return $this->title ?? '';
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getContent(): string
    {
        return $this->content ?? '';
    }
}

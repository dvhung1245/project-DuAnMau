<?php
// models/AdminUserModel.php
require_once PATH_MODEL . 'BaseModel.php';

class AdminUserModel extends BaseModel
{
    protected string $table = 'user'; // ✅ đúng tên bảng của bạn

    public function all(): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY id_user DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): array|null
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id_user = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(string $username, string $email, string $passwordHash): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (username, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $email, $passwordHash]);
    }

    public function updateOne(int $id, string $username, string $email, ?string $passwordHash = null): bool
    {
        if ($passwordHash) {
            $stmt = $this->conn->prepare("UPDATE {$this->table} SET username = ?, email = ?, password = ? WHERE id_user = ?");
            return $stmt->execute([$username, $email, $passwordHash, $id]);
        }
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET username = ?, email = ? WHERE id_user = ?");
        return $stmt->execute([$username, $email, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_user = ?");
        return $stmt->execute([$id]);
    }
}

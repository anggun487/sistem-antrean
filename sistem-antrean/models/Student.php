<?php

class Student
{
    private PDO $conn;
    private string $table = 'students';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }
    public function getAll(): array
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->conn->query($query);

        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        $student = $stmt->fetch();

        return $student ?: null;
    }

    public function create(array $data): bool
    {
        $query = "INSERT INTO {$this->table} (name, student_class, student_number, image)
                  VALUES (:name, :student_class, :student_number, :image)";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'name' => $data['name'],
            'student_class' => $data['student_class'],
            'student_number' => $data['student_number'],
            'image' => $data['image'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $query = "UPDATE {$this->table}
                  SET name = :name, student_class = :student_class, student_number = :student_number, image = :image
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'student_class' => $data['student_class'],
            'student_number' => $data['student_number'],
            'image' => $data['image'],
        ]);
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute(['id' => $id]);
    }
}

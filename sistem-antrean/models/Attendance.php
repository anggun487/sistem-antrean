<?php

class Attendance
{
    private PDO $conn;
    private string $table = 'attendances';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {
        $query = "SELECT attendances.*, students.name, students.student_class, students.student_number, students.image
                  FROM {$this->table} attendances
                  INNER JOIN students ON students.id = attendances.student_id
                  ORDER BY attendances.id DESC";
        $stmt = $this->conn->query($query);

        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $query = "INSERT INTO {$this->table} (student_id, attendance_date, check_in_time, check_out_time, status)
                  VALUES (:student_id, :attendance_date, :check_in_time, :check_out_time, :status)";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'student_id' => $data['student_id'],
            'attendance_date' => $data['attendance_date'],
            'check_in_time' => $data['check_in_time'],
            'check_out_time' => null,
            'status' => 'checked_in',
        ]);
    }

    public function markCheckedOut(int $id): bool
    {
        $query = "UPDATE {$this->table}
                  SET check_out_time = :check_out_time, status = :status
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'check_out_time' => date('H:i:s'),
            'status' => 'checked_out',
        ]);
    }

    public function hasOpenAttendance(int $studentId, string $attendanceDate): bool
    {
        $query = "SELECT COUNT(*) FROM {$this->table}
                  WHERE student_id = :student_id
                    AND attendance_date = :attendance_date
                    AND status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'student_id' => $studentId,
            'attendance_date' => $attendanceDate,
            'status' => 'checked_in',
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }
}

<?php

class AttendanceController
{
    private Attendance $attendanceModel;
    private Student $studentModel;

    public function __construct(PDO $db)
    {
        $this->attendanceModel = new Attendance($db);
        $this->studentModel = new Student($db);
    }

    public function index(): void
    {
        $attendances = $this->attendanceModel->getAll();
        require __DIR__ . '/../views/attendances/list.php';
    }

    public function create(): void
    {
        $students = $this->studentModel->getAll();
        require __DIR__ . '/../views/attendances/form.php';
    }

    public function store(): void
    {
        $data = [
            'student_id' => (int) ($_POST['student_id'] ?? 0),
            'attendance_date' => trim($_POST['attendance_date'] ?? ''),
            'check_in_time' => trim($_POST['check_in_time'] ?? ''),
        ];

        if ($data['student_id'] <= 0 || $data['attendance_date'] === '' || $data['check_in_time'] === '') {
            $_SESSION['error'] = 'Semua field antrean wajib diisi.';
            header('Location: ' . routeUrl('attendances', 'create'));
            exit;
        }

        if ($this->attendanceModel->hasOpenAttendance($data['student_id'], $data['attendance_date'])) {
            $_SESSION['error'] = 'Pasien ini sudah check-in dan belum menyelesaikan layanan pada tanggal tersebut.';
            header('Location: ' . routeUrl('attendances', 'create'));
            exit;
        }

        $this->attendanceModel->create($data);
        $_SESSION['success'] = 'Data antrean berhasil ditambahkan.';
        header('Location: ' . routeUrl('attendances'));
        exit;
    }

    public function checkOut(int $id): void
    {
        $this->attendanceModel->markCheckedOut($id);
        $_SESSION['success'] = 'Pasien berhasil ditandai selesai dilayani.';
        header('Location: ' . routeUrl('attendances'));
        exit;
    }
}

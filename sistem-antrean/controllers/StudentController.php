<?php

class StudentController
{
    private Student $studentModel;
    private string $uploadDir;

    public function __construct(PDO $db)
    {
        $this->studentModel = new Student($db);
        $this->uploadDir = __DIR__ . '/../uploads/students/';
    }

    public function index(): void
    {
        $students = $this->studentModel->getAll();
        require __DIR__ . '/../views/students/list.php';
    }

    public function create(): void
    {
        $student = null;
        $formAction = routeUrl('students', 'store');
        $pageTitle = 'Tambah Pasien';
        require __DIR__ . '/../views/students/form.php';
    }

    public function store(): void
    {
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'student_class' => trim($_POST['student_class'] ?? ''),
            'student_number' => trim($_POST['student_number'] ?? ''),
            'image' => null,
        ];

        if ($data['name'] === '' || $data['student_class'] === '' || $data['student_number'] === '') {
            $_SESSION['error'] = 'Semua field pasien wajib diisi.';
            header('Location: ' . routeUrl('students', 'create'));
            exit;
        }

        $uploadResult = $this->handleImageUpload();

        if (isset($uploadResult['error'])) {
            $_SESSION['error'] = $uploadResult['error'];
            header('Location: ' . routeUrl('students', 'create'));
            exit;
        }

        $data['image'] = $uploadResult['path'] ?? null;
        $this->studentModel->create($data);
        $_SESSION['success'] = 'Data pasien berhasil ditambahkan.';
        header('Location: ' . routeUrl('students'));
        exit;
    }

    public function edit(int $id): void
    {
        $student = $this->studentModel->getById($id);

        if (!$student) {
            $_SESSION['error'] = 'Data pasien tidak ditemukan.';
            header('Location: ' . routeUrl('students'));
            exit;
        }

        $formAction = routeUrl('students', 'update', $id);
        $pageTitle = 'Edit Pasien';
        require __DIR__ . '/../views/students/form.php';
    }

    public function update(int $id): void
    {
        $student = $this->studentModel->getById($id);

        if (!$student) {
            $_SESSION['error'] = 'Data pasien tidak ditemukan.';
            header('Location: ' . routeUrl('students'));
            exit;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'student_class' => trim($_POST['student_class'] ?? ''),
            'student_number' => trim($_POST['student_number'] ?? ''),
            'image' => $student['image'] ?? null,
        ];

        if ($data['name'] === '' || $data['student_class'] === '' || $data['student_number'] === '') {
            $_SESSION['error'] = 'Semua field pasien wajib diisi.';
            header('Location: ' . routeUrl('students', 'edit', $id));
            exit;
        }

        $uploadResult = $this->handleImageUpload();

        if (isset($uploadResult['error'])) {
            $_SESSION['error'] = $uploadResult['error'];
            header('Location: ' . routeUrl('students', 'edit', $id));
            exit;
        }

        if (!empty($_POST['remove_image'])) {
            $this->deleteImageFile($student['image'] ?? null);
            $data['image'] = null;
        }

        if (!empty($uploadResult['path'])) {
            $this->deleteImageFile($student['image'] ?? null);
            $data['image'] = $uploadResult['path'];
        }

        $this->studentModel->update($id, $data);
        $_SESSION['success'] = 'Data pasien berhasil diperbarui.';
        header('Location: ' . routeUrl('students'));
        exit;
    }

    public function delete(int $id): void
    {
        $student = $this->studentModel->getById($id);

        try {
            $this->studentModel->delete($id);
            $this->deleteImageFile($student['image'] ?? null);
            $_SESSION['success'] = 'Data pasien berhasil dihapus.';
        } catch (PDOException $exception) {
            $_SESSION['error'] = 'Pasien tidak dapat dihapus karena masih terkait dengan data antrean.';
        }

        header('Location: ' . routeUrl('students'));
        exit;
    }

    private function handleImageUpload(): array
    {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
            return ['path' => null];
        }

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Upload foto gagal. Silakan coba lagi.'];
        }

        $allowedMimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($fileInfo, $_FILES['image']['tmp_name']);
        finfo_close($fileInfo);

        if (!isset($allowedMimeTypes[$mimeType])) {
            return ['error' => 'Format foto harus JPG, PNG, atau WEBP.'];
        }

        if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            return ['error' => 'Ukuran foto maksimal 2MB.'];
        }

        if (!is_dir($this->uploadDir) && !mkdir($this->uploadDir, 0755, true) && !is_dir($this->uploadDir)) {
            return ['error' => 'Folder upload foto tidak dapat dibuat.'];
        }

        $filename = uniqid('student_', true) . '.' . $allowedMimeTypes[$mimeType];
        $destination = $this->uploadDir . $filename;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            return ['error' => 'Foto gagal disimpan ke server.'];
        }

        return ['path' => 'uploads/students/' . $filename];
    }

    private function deleteImageFile(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $fullPath = __DIR__ . '/../' . ltrim($relativePath, '/');

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}

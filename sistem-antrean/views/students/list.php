<?php
require __DIR__ . '/../partials/header.php';

$totalStudents = count($students);
$studentsWithImages = count(array_filter($students, static fn ($student) => !empty($student['image'])));
$latestStudentNumber = !empty($students) ? max(array_map(static fn ($student) => $student['student_number'], $students)) : '-';
?>

<section class="mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Total Pasien</div>
                <div class="metric-value"><?= $totalStudents; ?></div>
                <p class="section-subtitle mt-2">Seluruh pasien yang sudah tercatat dalam direktori rumah sakit.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Pasien Dengan Foto</div>
                <div class="metric-value"><?= $studentsWithImages; ?></div>
                <p class="section-subtitle mt-2">Profil yang sudah memiliki foto untuk identifikasi pasien lebih cepat.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">No. Rekam Terakhir</div>
                <div class="metric-value"><?= htmlspecialchars((string) $latestStudentNumber); ?></div>
                <p class="section-subtitle mt-2">Penanda cepat untuk nomor rekam pasien terbaru yang tercatat.</p>
            </div>
        </div>
    </div>
</section>

<section class="content-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="section-title mb-1">Direktori Pasien</h2>
            <p class="section-subtitle">Tampilan berbasis kartu untuk memudahkan petugas memindai foto, poli/ruangan, dan aksi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars(routeUrl('attendances')); ?>" class="btn btn-soft">Lihat Antrean</a>
            <a href="<?= htmlspecialchars(routeUrl('students', 'create')); ?>" class="btn btn-brand">Tambah Pasien</a>
        </div>
    </div>

    <?php if (empty($students)): ?>
        <div class="glass-card p-5 text-center">
            <h3 class="section-title mb-2">Belum ada data pasien</h3>
            <p class="section-subtitle mb-4">Mulai isi direktori dengan nama pasien, poli/ruangan, nomor rekam, dan foto profil.</p>
            <a href="<?= htmlspecialchars(routeUrl('students', 'create')); ?>" class="btn btn-brand">Input Pasien Pertama</a>
        </div>
    <?php else: ?>
        <div class="book-grid">
            <?php foreach ($students as $student): ?>
                <article class="book-card">
                    <?php if (!empty($student['image'])): ?>
                        <img src="<?= htmlspecialchars($student['image']); ?>" alt="<?= htmlspecialchars($student['name']); ?>" class="book-cover">
                    <?php else: ?>
                        <div class="book-cover-placeholder">No Photo</div>
                    <?php endif; ?>

                    <div class="p-4">
                        <div class="book-meta mb-3">
                            <span class="meta-chip">ID #<?= (int) $student['id']; ?></span>
                            <span class="meta-chip">No. RM <?= htmlspecialchars($student['student_number']); ?></span>
                        </div>

                        <h3 class="h4 fw-bold mb-2 text-dark"><?= htmlspecialchars($student['name']); ?></h3>
                        <p class="mb-4 text-secondary">Poli/Ruangan: <strong><?= htmlspecialchars($student['student_class']); ?></strong></p>

                        <div class="d-flex gap-2">
                            <a href="<?= htmlspecialchars(routeUrl('students', 'edit', (int) $student['id'])); ?>" class="btn btn-soft flex-fill">Edit</a>
                            <a href="<?= htmlspecialchars(routeUrl('students', 'delete', (int) $student['id'])); ?>" class="btn btn-danger flex-fill" onclick="return confirm('Hapus data pasien ini?');">Hapus</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>

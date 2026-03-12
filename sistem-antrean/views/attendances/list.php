<?php
require __DIR__ . '/../partials/header.php';

$totalAttendances = count($attendances);
$checkedInAttendances = count(array_filter($attendances, static fn ($attendance) => $attendance['status'] === 'checked_in'));
$checkedOutAttendances = count(array_filter($attendances, static fn ($attendance) => $attendance['status'] === 'checked_out'));
?>

<section class="mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Total Antrean</div>
                <div class="metric-value"><?= $totalAttendances; ?></div>
                <p class="section-subtitle mt-2">Seluruh riwayat kunjungan pasien yang tercatat di sistem.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Sedang Dilayani</div>
                <div class="metric-value"><?= $checkedInAttendances; ?></div>
                <p class="section-subtitle mt-2">Pasien yang sudah check-in dan belum menyelesaikan layanan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-label mb-2">Selesai Hari Ini</div>
                <div class="metric-value"><?= $checkedOutAttendances; ?></div>
                <p class="section-subtitle mt-2">Antrean yang sudah lengkap sampai status selesai layanan.</p>
            </div>
        </div>
    </div>
</section>

<section class="content-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="section-title mb-1">Riwayat Antrean</h2>
            <p class="section-subtitle">Setiap transaksi tampil sebagai kartu agar foto pasien dan status layanan lebih cepat terbaca.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= htmlspecialchars(routeUrl('students')); ?>" class="btn btn-soft">Data Pasien</a>
            <a href="<?= htmlspecialchars(routeUrl('attendances', 'create')); ?>" class="btn btn-brand">Input Antrean</a>
        </div>
    </div>

    <?php if (empty($attendances)): ?>
        <div class="glass-card p-5 text-center">
            <h3 class="section-title mb-2">Belum ada data antrean</h3>
            <p class="section-subtitle mb-4">Buka form antrean dan pilih pasien dari direktori visual.</p>
            <a href="<?= htmlspecialchars(routeUrl('attendances', 'create')); ?>" class="btn btn-brand">Buat Antrean</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($attendances as $attendance): ?>
                <div class="col-lg-6">
                    <article class="loan-card h-100">
                        <?php if (!empty($attendance['image'])): ?>
                            <img src="<?= htmlspecialchars($attendance['image']); ?>" alt="<?= htmlspecialchars($attendance['name']); ?>" class="loan-cover">
                        <?php else: ?>
                            <div class="loan-cover-placeholder">No Photo</div>
                        <?php endif; ?>

                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <h3 class="h4 fw-bold mb-1 text-dark"><?= htmlspecialchars($attendance['name']); ?></h3>
                                    <p class="mb-0 text-secondary">Poli/Ruangan: <strong><?= htmlspecialchars($attendance['student_class']); ?></strong></p>
                                </div>
                                <span class="status-pill <?= htmlspecialchars($attendance['status']); ?>">
                                    <?= htmlspecialchars($attendance['status'] === 'checked_out' ? 'Selesai' : 'Check-in'); ?>
                                </span>
                            </div>

                            <div class="book-meta mb-4">
                                <span class="meta-chip">Tanggal: <?= htmlspecialchars($attendance['attendance_date']); ?></span>
                                <span class="meta-chip">Check-in: <?= htmlspecialchars(substr($attendance['check_in_time'], 0, 5)); ?></span>
                                <span class="meta-chip">Selesai: <?= htmlspecialchars($attendance['check_out_time'] ? substr($attendance['check_out_time'], 0, 5) : '-'); ?></span>
                            </div>

                            <?php if ($attendance['status'] === 'checked_in'): ?>
                                <a href="<?= htmlspecialchars(routeUrl('attendances', 'checkout', (int) $attendance['id'])); ?>" class="btn btn-brand w-100" onclick="return confirm('Tandai pasien ini sudah selesai dilayani?');">Tandai Selesai</a>
                            <?php else: ?>
                                <div class="text-center py-2 text-success fw-bold">Layanan selesai</div>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>

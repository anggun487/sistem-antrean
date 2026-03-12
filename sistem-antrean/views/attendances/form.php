<?php require __DIR__ . '/../partials/header.php'; ?>

<section class="row g-4">
    <div class="col-lg-8">
        <div class="form-panel p-4 p-lg-5">
            <div class="mb-4">
                <h2 class="section-title mb-1">Form Antrean Pasien</h2>
                <p class="section-subtitle">Pilih pasien langsung dari kartu visual agar foto dan identitas terlihat jelas sebelum antrean dicatat.</p>
            </div>

            <form action="<?= htmlspecialchars(routeUrl('attendances', 'store')); ?>" method="post">
                <div class="mb-4">
                    <label class="form-label fw-semibold d-block mb-3">Pilih Pasien</label>
                    <div class="row g-3">
                        <?php if (empty($students)): ?>
                            <div class="col-12">
                                <div class="alert alert-warning mb-0">Belum ada data pasien yang bisa dimasukkan ke antrean.</div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <div class="col-md-6">
                                    <label class="selection-card h-100 d-block p-3">
                                        <div class="d-flex gap-3">
                                            <input class="form-check-input mt-1" type="radio" name="student_id" value="<?= $student['id']; ?>" required>
                                            <div class="flex-shrink-0">
                                                <?php if (!empty($student['image'])): ?>
                                                    <img src="<?= htmlspecialchars($student['image']); ?>" alt="<?= htmlspecialchars($student['name']); ?>" class="img-thumbnail rounded-4" style="width: 88px; height: 124px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="book-cover-placeholder rounded-4" style="width: 88px; height: 124px;">No Photo</div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <h5 class="card-title mb-1"><?= htmlspecialchars($student['name']); ?></h5>
                                                <p class="mb-2 text-secondary">Poli/Ruangan <?= htmlspecialchars($student['student_class']); ?></p>
                                                <span class="meta-chip">No. RM <?= htmlspecialchars($student['student_number']); ?></span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="attendance_date" class="form-label fw-semibold">Tanggal Kunjungan</label>
                        <input type="date" class="form-control fancy-input" id="attendance_date" name="attendance_date" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <div class="col-md-5">
                        <label for="check_in_time" class="form-label fw-semibold">Jam Check-in</label>
                        <input type="time" class="form-control fancy-input" id="check_in_time" name="check_in_time" value="<?= date('H:i'); ?>" required>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-brand">Simpan Antrean</button>
                    <a href="<?= htmlspecialchars(routeUrl('attendances')); ?>" class="btn btn-soft">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="glass-card p-4 p-lg-5 h-100">
            <span class="hero-badge text-bg-light text-dark">Panduan</span>
            <h3 class="section-title mt-3 mb-3">Alur cepat antrean</h3>
            <div class="d-grid gap-3">
                <div class="glass-card p-3">
                    <div class="metric-label mb-1">1. Pilih Pasien</div>
                    <p class="section-subtitle">Klik kartu pasien yang akan masuk antrean. Foto membantu memastikan identitas yang benar.</p>
                </div>
                <div class="glass-card p-3">
                    <div class="metric-label mb-1">2. Isi Data</div>
                    <p class="section-subtitle">Masukkan tanggal kunjungan dan jam check-in sesuai kedatangan pasien.</p>
                </div>
                <div class="glass-card p-3">
                    <div class="metric-label mb-1">3. Pantau Status</div>
                    <p class="section-subtitle">Setelah layanan selesai, tandai transaksi pada halaman riwayat antrean sebagai selesai.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>

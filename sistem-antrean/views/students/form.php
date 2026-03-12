<?php require __DIR__ . '/../partials/header.php'; ?>

<section class="row g-4 align-items-start">
    <div class="col-lg-5">
        <div class="glass-card p-4 p-lg-5 h-100">
            <span class="hero-badge text-bg-light text-dark">Editor Pasien</span>
            <h2 class="section-title mt-3 mb-3"><?= htmlspecialchars($pageTitle); ?></h2>
            <p class="section-subtitle mb-4">Lengkapi informasi pasien dan tambahkan foto agar direktori pasien serta halaman antrean lebih mudah dipindai.</p>

            <?php if (!empty($student['image'])): ?>
                <img src="<?= htmlspecialchars($student['image']); ?>" alt="<?= htmlspecialchars($student['name'] ?? 'Pasien'); ?>" class="img-fluid rounded-4 shadow-sm mb-3" style="max-height: 360px; object-fit: cover;">
            <?php else: ?>
                <div class="book-cover-placeholder rounded-4 mb-3" style="height: 360px;">Preview Foto</div>
            <?php endif; ?>

            <div class="book-meta">
                <span class="meta-chip">Format: JPG/PNG/WEBP</span>
                <span class="meta-chip">Ukuran max 2MB</span>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="form-panel p-4 p-lg-5">
            <form action="<?= htmlspecialchars($formAction); ?>" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">Nama Pasien</label>
                        <input type="text" class="form-control fancy-input" id="name" name="name" value="<?= htmlspecialchars($student['name'] ?? ''); ?>" required>
                    </div>

                    <div class="col-md-7">
                        <label for="student_class" class="form-label fw-semibold">Poli / Ruangan</label>
                        <input type="text" class="form-control fancy-input" id="student_class" name="student_class" value="<?= htmlspecialchars($student['student_class'] ?? ''); ?>" required>
                    </div>

                    <div class="col-md-5">
                        <label for="student_number" class="form-label fw-semibold">No. Rekam Medis</label>
                        <input type="text" class="form-control fancy-input" id="student_number" name="student_number" value="<?= htmlspecialchars($student['student_number'] ?? ''); ?>" required>
                    </div>

                    <div class="col-12">
                        <label for="image" class="form-label fw-semibold">Upload Foto Pasien</label>
                        <input type="file" class="form-control fancy-file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Gunakan foto yang jelas agar kartu pasien dan data antrean lebih mudah dikenali.</div>
                    </div>

                    <?php if (!empty($student['image'])): ?>
                        <div class="col-12">
                            <div class="glass-card p-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                    <label class="form-check-label" for="remove_image">Hapus foto saat ini jika ingin mengganti tampilan profil pasien.</label>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-brand">Simpan Pasien</button>
                    <a href="<?= htmlspecialchars(routeUrl('students')); ?>" class="btn btn-soft">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>

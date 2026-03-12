<?php
$currentModule = $module ?? ($_GET['module'] ?? 'students');
$pageHeadings = [
    'students' => [
        'eyebrow' => 'Dashboard Pasien',
        'title' => 'Kelola data pasien dan dokumentasi profil untuk kebutuhan antrean rumah sakit.',
        'description' => 'Tambahkan pasien, unggah foto identifikasi, dan lihat direktori pasien dalam format visual yang mudah dipindai petugas.',
    ],
    'attendances' => [
        'eyebrow' => 'Dashboard Antrean',
        'title' => 'Pantau proses check-in pasien hingga antrean layanan selesai.',
        'description' => 'Pilih pasien dari kartu visual, catat waktu kedatangan, dan selesaikan status layanan dengan cepat.',
    ],
];
$heroContent = $pageHeadings[$currentModule] ?? $pageHeadings['students'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrean Rumah Sakit RS Pertama Hati</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-deep: #103b46;
            --brand-teal: #1d7482;
            --brand-mint: #8fd2cb;
            --brand-coral: #ef7f64;
            --brand-sand: #fff4e8;
            --brand-paper: #f9fcfb;
            --brand-ink: #17313a;
            --surface: rgba(255, 255, 255, 0.78);
            --surface-strong: rgba(255, 255, 255, 0.9);
            --border-soft: rgba(16, 59, 70, 0.1);
            --shadow-soft: 0 24px 60px rgba(16, 59, 70, 0.12);
            --shadow-strong: 0 32px 80px rgba(16, 59, 70, 0.18);
        }

        body {
            font-family: 'Manrope', sans-serif;
            color: var(--brand-ink);
            background:
                radial-gradient(circle at top left, rgba(143, 210, 203, 0.32), transparent 28%),
                radial-gradient(circle at right 10%, rgba(239, 127, 100, 0.2), transparent 24%),
                linear-gradient(180deg, #edf7f7 0%, #fffaf3 52%, #f2fbf8 100%);
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.12) 1px, transparent 1px);
            background-size: 34px 34px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.2), transparent 85%);
            z-index: 0;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 10;
            backdrop-filter: blur(18px);
            background: rgba(16, 59, 70, 0.84);
            box-shadow: 0 18px 40px rgba(16, 59, 70, 0.16);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .navbar-brand {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            letter-spacing: -0.02em;
            max-width: 420px;
            line-height: 1.05;
        }

        .nav-pill {
            color: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 999px;
            padding: 0.7rem 1.05rem;
            margin-left: 0.5rem;
            transition: all 0.2s ease;
        }

        .nav-pill:hover,
        .nav-pill.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(239, 127, 100, 0.9), rgba(29, 116, 130, 0.95));
            border-color: transparent;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.16);
        }

        .hero-shell {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at top right, rgba(143, 210, 203, 0.34), transparent 28%),
                linear-gradient(140deg, #103b46 0%, #165866 52%, #1f7280 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 36px;
            box-shadow: var(--shadow-strong);
        }

        .hero-shell::before,
        .hero-shell::after {
            content: '';
            position: absolute;
            border-radius: 32px;
        }

        .hero-shell::before {
            width: 320px;
            height: 320px;
            right: -120px;
            top: -120px;
            background: linear-gradient(135deg, rgba(239, 127, 100, 0.42), rgba(255, 255, 255, 0));
            transform: rotate(18deg);
        }

        .hero-shell::after {
            width: 260px;
            height: 260px;
            left: -100px;
            bottom: -120px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.14), rgba(143, 210, 203, 0.08));
            transform: rotate(-20deg);
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.95rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: 0.86rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2rem, 3vw, 3.35rem);
            line-height: 1.03;
            letter-spacing: -0.04em;
        }

        .hero-lead {
            max-width: 640px;
            color: rgba(255, 255, 255, 0.74);
            font-size: 1.02rem;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .hero-meta-card {
            min-width: 160px;
            padding: 0.9rem 1rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-meta-label {
            display: block;
            color: rgba(255, 255, 255, 0.68);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.3rem;
        }

        .hero-meta-value {
            color: #fff;
            font-weight: 800;
            font-size: 1rem;
        }

        .glass-card,
        .content-card {
            background: var(--surface-strong);
            border: 1px solid var(--border-soft);
            border-radius: 28px;
            box-shadow: var(--shadow-soft);
        }

        .content-card {
            overflow: hidden;
            backdrop-filter: blur(12px);
        }

        .metric-card {
            position: relative;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(245, 252, 251, 0.94));
            border: 1px solid rgba(16, 59, 70, 0.08);
            border-radius: 24px;
            padding: 1.3rem;
            height: 100%;
            overflow: hidden;
        }

        .metric-card::before {
            content: '';
            position: absolute;
            inset: 0 auto auto 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--brand-teal), var(--brand-coral));
        }

        .metric-label {
            color: #648089;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .metric-value {
            font-family: 'Outfit', sans-serif;
            font-size: 2.15rem;
            font-weight: 800;
            line-height: 1;
            color: var(--brand-deep);
        }

        .section-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--brand-deep);
        }

        .section-subtitle {
            color: #627983;
            margin-bottom: 0;
        }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand-coral), #f29d71);
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 16px;
            padding: 0.8rem 1.15rem;
            box-shadow: 0 14px 30px rgba(239, 127, 100, 0.26);
        }

        .btn-brand:hover {
            color: #fff;
            background: linear-gradient(135deg, #f18f6f, #ef7f64);
        }

        .btn-soft {
            background: rgba(29, 116, 130, 0.07);
            border: 1px solid rgba(29, 116, 130, 0.1);
            color: var(--brand-deep);
            font-weight: 700;
            border-radius: 16px;
            padding: 0.8rem 1.15rem;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.4rem;
        }

        .book-card,
        .loan-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(247, 252, 251, 0.96));
            border: 1px solid rgba(16, 59, 70, 0.08);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 36px rgba(16, 59, 70, 0.08);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .book-card:hover,
        .loan-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 44px rgba(16, 59, 70, 0.14);
        }

        .book-cover,
        .loan-cover {
            width: 100%;
            height: 230px;
            object-fit: cover;
            background: linear-gradient(135deg, #d7f0ed, #fff1df);
        }

        .book-cover-placeholder,
        .loan-cover-placeholder {
            width: 100%;
            height: 230px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                linear-gradient(135deg, rgba(143, 210, 203, 0.28), rgba(239, 127, 100, 0.22)),
                repeating-linear-gradient(45deg, rgba(255, 255, 255, 0.32) 0 14px, rgba(255, 255, 255, 0.12) 14px 28px);
            color: var(--brand-deep);
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .book-meta,
        .loan-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
        }

        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.75rem;
            border-radius: 999px;
            background: rgba(29, 116, 130, 0.1);
            color: var(--brand-deep);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .fancy-input,
        .fancy-select,
        .fancy-file {
            border-radius: 18px;
            border: 1px solid rgba(16, 59, 70, 0.12);
            padding: 0.85rem 1rem;
            background: rgba(255, 255, 255, 0.92);
        }

        .fancy-input:focus,
        .fancy-select:focus,
        .fancy-file:focus {
            border-color: rgba(29, 116, 130, 0.42);
            box-shadow: 0 0 0 0.25rem rgba(29, 116, 130, 0.14);
        }

        .form-panel {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.97), rgba(246, 251, 250, 0.95));
            border: 1px solid rgba(16, 59, 70, 0.08);
            border-radius: 30px;
            box-shadow: var(--shadow-soft);
        }

        .selection-card {
            cursor: pointer;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(16, 59, 70, 0.08);
            transition: all 0.18s ease;
        }

        .selection-card:hover {
            transform: translateY(-2px);
            border-color: rgba(29, 116, 130, 0.26);
            box-shadow: 0 16px 30px rgba(16, 59, 70, 0.08);
        }

        .selection-card input[type="radio"] {
            accent-color: var(--brand-teal);
            transform: scale(1.15);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.48rem 0.8rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.03em;
        }

        .status-pill.checked_in {
            background: rgba(239, 127, 100, 0.16);
            color: #b04832;
        }

        .status-pill.checked_out {
            background: rgba(29, 116, 130, 0.16);
            color: #165866;
        }

        .alert {
            border: none;
            border-radius: 20px;
            box-shadow: 0 14px 30px rgba(16, 59, 70, 0.08);
        }

        .footer-note {
            color: #6a7f88;
            font-size: 0.9rem;
        }

        .surface-panel {
            position: relative;
            z-index: 1;
        }

        .summary-panel {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.9), rgba(243, 250, 249, 0.84));
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 28px;
            padding: 1.4rem;
            color: var(--brand-ink);
        }

        .summary-panel .metric-label {
            color: #69818a;
        }

        .summary-panel .metric-value {
            font-size: 2.4rem;
        }

        .summary-list {
            display: grid;
            gap: 0.75rem;
            margin-top: 1.1rem;
        }

        .summary-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 0.95rem;
            border-radius: 18px;
            background: rgba(16, 59, 70, 0.05);
        }

        .summary-bullet {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--brand-coral), var(--brand-teal));
            box-shadow: 0 0 0 6px rgba(29, 116, 130, 0.08);
        }

        @media (max-width: 991.98px) {
            .navbar-brand {
                max-width: none;
            }

            .nav-pill {
                margin-left: 0;
                margin-top: 0.6rem;
            }

            .book-cover,
            .loan-cover,
            .book-cover-placeholder,
            .loan-cover-placeholder {
                height: 220px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark topbar py-3">
        <div class="container">
            <a class="navbar-brand" href="<?= htmlspecialchars(routeUrl()); ?>">Sistem Antrean Rumah Sakit RS Pertama Hati</a>
            <div class="navbar-nav flex-row flex-wrap">
                <a class="nav-link nav-pill <?= $currentModule === 'students' ? 'active' : ''; ?>" href="<?= htmlspecialchars(routeUrl('students')); ?>">Data Pasien</a>
                <a class="nav-link nav-pill <?= $currentModule === 'attendances' ? 'active' : ''; ?>" href="<?= htmlspecialchars(routeUrl('attendances')); ?>">Antrean</a>
            </div>
        </div>
    </nav>

    <div class="container py-4 pb-5 surface-panel">
        <section class="hero-shell p-4 p-lg-5 mb-4 text-white">
            <div class="hero-content row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="hero-badge"><?= htmlspecialchars($heroContent['eyebrow']); ?></span>
                    <h1 class="hero-title mt-3 mb-3"><?= htmlspecialchars($heroContent['title']); ?></h1>
                    <p class="hero-lead mb-0"><?= htmlspecialchars($heroContent['description']); ?></p>
                    <div class="hero-meta">
                        <div class="hero-meta-card">
                            <span class="hero-meta-label">Fokus</span>
                            <span class="hero-meta-value">Operasional pasien</span>
                        </div>
                        <div class="hero-meta-card">
                            <span class="hero-meta-label">Mode kerja</span>
                            <span class="hero-meta-value">Check-in cepat</span>
                        </div>
                        <div class="hero-meta-card">
                            <span class="hero-meta-label">Output</span>
                            <span class="hero-meta-value">Antrean lebih terbaca</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="summary-panel">
                        <div class="metric-label mb-2">Instansi</div>
                        <div class="metric-value mb-2">RS Pertama Hati</div>
                        <p class="mb-0 footer-note">Dashboard operasional bergaya klinis untuk pendaftaran pasien, identifikasi visual, dan status antrean layanan.</p>
                        <div class="summary-list">
                            <div class="summary-item">
                                <span class="summary-bullet"></span>
                                <span>Identitas pasien mudah dipindai dari kartu visual.</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-bullet"></span>
                                <span>Status antrean tampil tegas dari check-in sampai selesai.</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-bullet"></span>
                                <span>Upload foto tetap tersedia untuk verifikasi cepat.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

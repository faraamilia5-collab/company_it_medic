<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah - Techno Medic</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #334155; }
        .text-teal { color: #14b8a6 !important; }
        .breadcrumb-area { background: #f8fafc; padding: 15px 0; border-bottom: 1px solid #e2e8f0; }
        .breadcrumb-item a { text-decoration: none; color: #64748b; font-weight: 600; font-size: 0.9rem; }
        .breadcrumb-item.active { color: #14b8a6; font-weight: 700; font-size: 0.9rem; }
        .page-title { font-weight: 800; font-size: 2.5rem; color: #0f172a; margin-bottom: 25px; }
        .sidebar-card { background: #f0fdfa; border: none; border-radius: 20px; padding: 25px; position: sticky; top: 100px; }
        .sidebar-title { font-weight: 800; color: #0f172a; margin-bottom: 20px; border-left: 5px solid #14b8a6; padding-left: 15px; font-size: 1.1rem; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 12px 15px; background: #fff; margin-bottom: 10px; border-radius: 12px; text-decoration: none; color: #334155; font-weight: 700; transition: 0.3s; border: 1px solid #e2e8f0; font-size: 0.9rem; }
        .sidebar-link:hover, .sidebar-link.active { background: #14b8a6; color: #fff !important; transform: translateX(5px); border-color: #14b8a6; }
        .timeline-item { border-left: 3px solid #14b8a6; padding-left: 20px; position: relative; margin-bottom: 30px; }
        .timeline-item::before { content: ''; position: absolute; width: 15px; height: 15px; background: #14b8a6; border-radius: 50%; left: -9px; top: 5px; }
    </style>
</head>
<body>

<?php $this->load->view('header'); ?>

<div class="breadcrumb-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('home'); ?>">Beranda</a></li>
                <li class="breadcrumb-item active">Sejarah</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <h1 class="page-title">Sejarah <span class="text-teal">Kami</span></h1>
            <div class="timeline-item">
                <h5 class="fw-bold text-teal">2020 - Pendirian</h5>
                <p>Techno Medic resmi didirikan sebagai startup pengembang SIMRS sederhana untuk membantu puskesmas lokal.</p>
            </div>
            <div class="timeline-item">
                <h5 class="fw-bold text-teal">2022 - Ekspansi Nasional</h5>
                <p>Mulai bekerja sama dengan berbagai Rumah Sakit Pemerintah dan Swasta di tingkat nasional.</p>
            </div>
            <div class="timeline-item">
                <h5 class="fw-bold text-teal">2024 - Transformasi Digital</h5>
                <p>Fokus pada integrasi SatuSehat dan pengembangan ekosistem kesehatan digital berbasis cloud.</p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm">
                <h5 class="sidebar-title">Tentang Kami</h5>
                <a href="<?= site_url('home/tentang_kami'); ?>" class="sidebar-link"><i class="fas fa-chevron-right small"></i> Profil Perusahaan</a>
                <a href="<?= site_url('home/sejarah'); ?>" class="sidebar-link active"><i class="fas fa-chevron-right small"></i> Sejarah</a>
                <a href="<?= site_url('home/visi_misi'); ?>" class="sidebar-link"><i class="fas fa-chevron-right small"></i> Visi & Misi</a>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 border-top">
    <p class="fw-bold mb-0">© 2026 PT Indo Techno Medic.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
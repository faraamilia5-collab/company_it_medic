<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi & Misi - Techno Medic</title>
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
        .mission-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 15px; padding: 20px; margin-bottom: 15px; transition: 0.3s; }
        .mission-box:hover { border-color: #14b8a6; box-shadow: 0 5px 15px rgba(20, 184, 166, 0.1); }
        .mission-number { width: 35px; height: 35px; background: #14b8a6; color: #fff; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<?php $this->load->view('header'); ?>

<div class="breadcrumb-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('home'); ?>">Beranda</a></li>
                <li class="breadcrumb-item active">Visi & Misi</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <h1 class="page-title">Visi & <span class="text-teal">Misi</span></h1>
            
            <h4 class="fw-bold mb-3"><i class="fas fa-eye text-teal me-2"></i> Visi Kami</h4>
            <p class="mb-5 lead">Menjadi mitra terpercaya dalam transformasi kesehatan digital yang inovatif dan terintegrasi di seluruh Indonesia.</p>

            <h4 class="fw-bold mb-3"><i class="fas fa-bullseye text-teal me-2"></i> Misi Kami</h4>
            <div class="mission-box">
                <div class="mission-number">1</div>
                <p class="mb-0 fw-600">Menyediakan sistem informasi kesehatan yang aman, cepat, dan mudah digunakan.</p>
            </div>
            <div class="mission-box">
                <div class="mission-number">2</div>
                <p class="mb-0 fw-600">Mendorong standarisasi data kesehatan nasional melalui integrasi teknologi.</p>
            </div>
            <div class="mission-box">
                <div class="mission-number">3</div>
                <p class="mb-0 fw-600">Memberikan dukungan teknis terbaik untuk operasional fasilitas kesehatan.</p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm">
                <h5 class="sidebar-title">Tentang Kami</h5>
                <a href="<?= site_url('home/tentang_kami'); ?>" class="sidebar-link"><i class="fas fa-chevron-right small"></i> Profil Perusahaan</a>
                <a href="<?= site_url('home/sejarah'); ?>" class="sidebar-link"><i class="fas fa-chevron-right small"></i> Sejarah</a>
                <a href="<?= site_url('home/visi_misi'); ?>" class="sidebar-link active"><i class="fas fa-chevron-right small"></i> Visi & Misi</a>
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
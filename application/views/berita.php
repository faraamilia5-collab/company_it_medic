<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Artikel - Techno Medic</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #334155; }
        .text-teal { color: #14b8a6 !important; }
        .breadcrumb-area { background: #f8fafc; padding: 15px 0; border-bottom: 1px solid #e2e8f0; }
        .sidebar-card { background: #f0fdfa; border-radius: 20px; padding: 25px; position: sticky; top: 100px; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 12px 15px; background: #fff; margin-bottom: 10px; border-radius: 12px; text-decoration: none; color: #334155; font-weight: 700; transition: 0.3s; border: 1px solid #e2e8f0; }
        .sidebar-link:hover, .sidebar-link.active { background: #14b8a6; color: #fff !important; border-color: #14b8a6; }
        
        /* News Card */
        .news-card { border: none; border-radius: 20px; overflow: hidden; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .news-card:hover { transform: translateY(-10px); box-shadow: 0 10px 25px rgba(20, 184, 166, 0.15); }
        .news-img { height: 200px; object-fit: cover; width: 100%; }
        .news-date { font-size: 0.8rem; color: #14b8a6; font-weight: 700; }
        .news-title { font-weight: 800; font-size: 1.2rem; margin-top: 10px; color: #0f172a; }
    </style>
</head>
<body>

<?php $this->load->view('header'); ?>

<div class="breadcrumb-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('home'); ?>" class="text-decoration-none text-muted">Beranda</a></li>
                <li class="breadcrumb-item active text-teal fw-bold">Berita</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <h1 class="fw-800 mb-4">Berita <span class="text-teal">Terbaru</span></h1>
            <div class="row">
                <div class="col-md-6">
                    <div class="card news-card">
                        <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=500" class="news-img" alt="Berita 1">
                        <div class="card-body p-4">
                            <span class="news-date"><i class="far fa-calendar-alt me-1"></i> 27 Feb 2026</span>
                            <h5 class="news-title">Integrasi Sistem SATUSEHAT Kini Lebih Mudah</h5>
                            <p class="small text-muted">Techno Medic meluncurkan fitur sinkronisasi otomatis untuk semua mitra...</p>
                            <a href="#" class="btn btn-sm text-teal fw-bold p-0">Baca Selengkapnya →</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card news-card">
                        <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=500" class="news-img" alt="Berita 2">
                        <div class="card-body p-4">
                            <span class="news-date"><i class="far fa-calendar-alt me-1"></i> 20 Feb 2026</span>
                            <h5 class="news-title">Workshop Digitalisasi RS di Yogyakarta</h5>
                            <p class="small text-muted">Meningkatkan efisiensi layanan melalui rekam medis elektronik yang aman...</p>
                            <a href="#" class="btn btn-sm text-teal fw-bold p-0">Baca Selengkapnya →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm">
                <h5 class="fw-bold mb-3 border-start border-4 border-teal ps-3">Info</h5>
               <a href="<?= site_url('home/detail_berita/1'); ?>" class="btn btn-sm text-teal fw-bold p-0">
    Baca Selengkapnya →
</a>

<a href="<?= site_url('home/detail_berita/2'); ?>" class="btn btn-sm text-teal fw-bold p-0">
    Baca Selengkapnya →
</a>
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
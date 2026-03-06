<?php
// Logika sederhana untuk ganti isi berita tanpa buat file baru
$id = $this->uri->segment(3); // Mengambil angka 1 atau 2 dari URL

if ($id == '2') {
    $judul = "Workshop Digitalisasi RS di Yogyakarta";
    $gambar = "https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1000";
    $tanggal = "20 Februari 2026";
    $isi = "Meningkatkan efisiensi layanan melalui rekam medis elektronik yang aman. Workshop ini dihadiri oleh berbagai stakeholder kesehatan di DIY untuk membahas masa depan layanan kesehatan digital yang lebih terintegrasi.";
} else {
    // Default Berita 1
    $judul = "Integrasi Sistem SATUSEHAT Kini Lebih Mudah";
    $gambar = "https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1000";
    $tanggal = "27 Februari 2026";
    $isi = "Techno Medic meluncurkan fitur sinkronisasi otomatis untuk semua mitra guna mendukung transformasi digital kesehatan nasional. Sistem ini memastikan data rekam medis terhubung langsung ke server Kemenkes secara real-time.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul; ?> - Techno Medic</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #334155; }
        .text-teal { color: #14b8a6 !important; }
        .breadcrumb-area { background: #f8fafc; padding: 15px 0; border-bottom: 1px solid #e2e8f0; }
        .post-title { font-weight: 800; font-size: 2.2rem; color: #0f172a; line-height: 1.3; margin-bottom: 20px; }
        .main-img { width: 100%; border-radius: 20px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .sidebar-card { background: #f0fdfa; border-radius: 20px; padding: 25px; position: sticky; top: 100px; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 12px 15px; background: #fff; margin-bottom: 10px; border-radius: 12px; text-decoration: none; color: #334155; font-weight: 700; transition: 0.3s; border: 1px solid #e2e8f0; }
        .sidebar-link:hover { background: #14b8a6; color: #fff !important; transform: translateX(5px); }
    </style>
</head>
<body>

<?php $this->load->view('header'); ?>

<div class="breadcrumb-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('home'); ?>" class="text-decoration-none text-muted">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('home/berita'); ?>" class="text-decoration-none text-muted">Berita</a></li>
                <li class="breadcrumb-item active text-teal fw-bold">Detail</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="mb-3 text-muted fw-bold small">
                <i class="far fa-calendar-alt text-teal me-2"></i> <?= $tanggal; ?>
            </div>
            <h1 class="post-title"><?= $judul; ?></h1>
            <img src="<?= $gambar; ?>" class="main-img" alt="Berita">
            <div class="content-body">
                <p style="font-size: 1.1rem; line-height: 1.8; text-align: justify;"><?= $isi; ?></p>
            </div>
            <a href="<?= site_url('home/berita'); ?>" class="btn btn-outline-secondary rounded-pill px-4 mt-4 fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm">
                <h5 class="fw-bold mb-3 border-start border-4 border-teal ps-3">Informasi Lain</h5>
                <a href="<?= site_url('home/berita'); ?>" class="sidebar-link active">
                    <i class="fas fa-chevron-right small"></i> Berita Terbaru
                </a>
                <a href="<?= site_url('home/tentang_kami'); ?>" class="sidebar-link">
                    <i class="fas fa-chevron-right small"></i> Tentang Kami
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
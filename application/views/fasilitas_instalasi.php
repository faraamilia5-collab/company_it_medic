<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas Instalasi - Techno Medic</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; background-color: #f8fafc; }
        .text-teal { color: #14b8a6 !important; }
        .bg-teal { background-color: #14b8a6 !important; }
        .breadcrumb-area { background: #fff; padding: 15px 0; border-bottom: 1px solid #e2e8f0; }
        
        /* Sidebar Styling Tanpa Ikon */
        .sidebar-card { background: #f0fdfa; border-radius: 20px; padding: 25px; position: sticky; top: 100px; }
        .sidebar-link { 
            display: block; 
            padding: 12px 20px; 
            background: #fff; 
            margin-bottom: 10px; 
            border-radius: 12px; 
            text-decoration: none; 
            color: #334155; 
            font-weight: 700; 
            transition: 0.3s; 
            border: 1px solid #e2e8f0; 
        }
        .sidebar-link:hover, .sidebar-link.active { 
            background: #14b8a6; 
            color: #fff !important; 
            border-color: #14b8a6; 
        }
        
        .content-card { background: #fff; border-radius: 20px; padding: 40px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .step-item { border-left: 3px solid #14b8a6; padding-left: 20px; margin-bottom: 30px; position: relative; }
        .step-item::before { content: ''; position: absolute; left: -10px; top: 0; width: 18px; height: 18px; background: #14b8a6; border-radius: 50%; border: 4px solid #f0fdfa; }
    </style>
</head>
<body>

<?php $this->load->view('header'); ?>

<div class="breadcrumb-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('home'); ?>" class="text-decoration-none text-muted">Beranda</a></li>
                <li class="breadcrumb-item text-muted">Fasilitas</li>
                <li class="breadcrumb-item active text-teal fw-bold">Fasilitas Instalasi</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="content-card">
                <h1 class="fw-800 mb-4">Fasilitas <span class="text-teal">Instalasi</span></h1>
                
                <p class="lead text-muted mb-5">Tim ahli kami siap melakukan implementasi sistem secara langsung di lokasi Anda untuk memastikan semua berjalan optimal.</p>

                <h5 class="fw-bold mb-4">Apa yang kami lakukan?</h5>

                <div class="step-item">
                    <h6 class="fw-bold text-dark mb-1">Instalasi Infrastruktur</h6>
                    <p class="text-muted small">Setting server, jaringan lokal, dan konfigurasi database sesuai kebutuhan rumah sakit/klinik.</p>
                </div>

                <div class="step-item">
                    <h6 class="fw-bold text-dark mb-1">Pelatihan (User Training)</h6>
                    <p class="text-muted small">Edukasi cara penggunaan sistem secara mendalam untuk dokter, perawat, dan seluruh staf administrasi.</p>
                </div>

                <div class="step-item mb-0">
                    <h6 class="fw-bold text-dark mb-1">Pendampingan Go-Live</h6>
                    <p class="text-muted small">Tim kami akan standby langsung di lokasi saat sistem pertama kali digunakan secara resmi untuk menangani kendala teknis secara cepat.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm">
                <h5 class="fw-bold mb-3 border-start border-4 border-teal ps-3">Fasilitas Kami</h5>
                <a href="<?= site_url('home/fasilitas_pelayanan'); ?>" class="sidebar-link">
                    Fasilitas Pelayanan
                </a>
                <a href="<?= site_url('home/fasilitas_instalasi'); ?>" class="sidebar-link active">
                    Fasilitas Instalasi
                </a>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
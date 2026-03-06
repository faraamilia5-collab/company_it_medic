<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas Pelayanan - Techno Medic</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }
        .text-teal { color: #14b8a6 !important; }
        .breadcrumb-area { background: #f8fafc; padding: 15px 0; border-bottom: 1px solid #e2e8f0; }
        .sidebar-card { background: #f0fdfa; border-radius: 20px; padding: 25px; position: sticky; top: 100px; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 12px 15px; background: #fff; margin-bottom: 10px; border-radius: 12px; text-decoration: none; color: #334155; font-weight: 700; transition: 0.3s; border: 1px solid #e2e8f0; }
        .sidebar-link:hover, .sidebar-link.active { background: #14b8a6; color: #fff !important; border-color: #14b8a6; }
        .facility-card { border: 1px solid #e2e8f0; border-radius: 15px; padding: 20px; transition: 0.3s; background: #fff; }
        .facility-card:hover { border-color: #14b8a6; transform: translateY(-5px); }
    </style>
</head>
<body>

<?php $this->load->view('header'); ?>

<div class="breadcrumb-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('home'); ?>" class="text-decoration-none text-muted">Beranda</a></li>
                <li class="breadcrumb-item active text-teal fw-bold">Fasilitas Pelayanan</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <h1 class="fw-800 mb-4">Fasilitas <span class="text-teal">Pelayanan</span></h1>
            
            <div class="mb-5">
                <img src="<?= base_url('assets/img/pelayanan.jpg'); ?>" class="img-fluid rounded-4 shadow-sm" alt="Fasilitas Pelayanan" onerror="this.src='https://via.placeholder.com/800x400?text=Foto+Pelayanan+Kami'">
            </div>

            <div class="row g-4">
                <?php 
                $pelayanan = [
                    ['t' => 'Support 24/7', 'd' => 'Bantuan teknis kapanpun Anda butuhkan.', 'i' => 'fa-headset'],
                    ['t' => 'Update Sistem', 'd' => 'Pembaruan fitur berkala secara gratis.', 'i' => 'fa-sync'],
                    ['t' => 'Keamanan Data', 'd' => 'Enkripsi data medis standar internasional.', 'i' => 'fa-shield-alt'],
                    ['t' => 'Cloud Storage', 'd' => 'Penyimpanan data yang aman dan lega.', 'i' => 'fa-cloud']
                ];
                foreach ($pelayanan as $p): ?>
                <div class="col-md-6">
                    <div class="facility-card shadow-sm h-100">
                        <div class="icon-box mb-3 text-teal fs-3"><i class="fas <?= $p['i']; ?>"></i></div>
                        <h6 class="fw-bold"><?= $p['t']; ?></h6>
                        <p class="small text-muted mb-0"><?= $p['d']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm">
                <h5 class="fw-bold mb-3 border-start border-4 border-teal ps-3">Fasilitas</h5>
                <a href="<?= site_url('home/fasilitas_pelayanan'); ?>" class="sidebar-link active">Fasilitas Pelayanan</a>
                <a href="<?= site_url('home/fasilitas_instalasi'); ?>" class="sidebar-link">Fasilitas Instalasi</a>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('footer'); ?>
</body>
</html>
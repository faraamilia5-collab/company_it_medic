<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Perusahaan - Techno Medic</title>
    
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logoIT.png'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #334155; }
        .text-teal { color: #14b8a6 !important; }
        
        /* Breadcrumb Section */
        .breadcrumb-area { background: #f8fafc; padding: 15px 0; border-bottom: 1px solid #e2e8f0; }
        .breadcrumb-item a { text-decoration: none; color: #64748b; font-weight: 600; font-size: 0.9rem; }
        .breadcrumb-item.active { color: #14b8a6; font-weight: 700; font-size: 0.9rem; }

        /* Content Area */
        .page-title { font-weight: 800; font-size: 2.5rem; color: #0f172a; margin-bottom: 25px; }
        .content-text p { line-height: 1.8; color: #475569; margin-bottom: 20px; text-align: justify; }

        /* Sidebar Styling */
        .sidebar-card { background: #f0fdfa; border: none; border-radius: 20px; padding: 25px; position: sticky; top: 100px; }
        .sidebar-title { font-weight: 800; color: #0f172a; margin-bottom: 20px; border-left: 5px solid #14b8a6; padding-left: 15px; font-size: 1.1rem; }
        .sidebar-link { 
            display: flex; align-items: center; gap: 10px; 
            padding: 12px 15px; background: #fff; margin-bottom: 10px;
            border-radius: 12px; text-decoration: none; color: #334155;
            font-weight: 700; transition: 0.3s; border: 1px solid #e2e8f0; font-size: 0.9rem;
        }
        .sidebar-link:hover { 
            background: #14b8a6; color: #fff !important; transform: translateX(5px); border-color: #14b8a6;
        }
        .sidebar-link.active { 
            background: #14b8a6; color: #fff !important; border-color: #14b8a6;
        }
        
        .img-profile { width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<?php $this->load->view('header'); ?>

<div class="breadcrumb-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('home'); ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="#">Tentang Kami</a></li>
                <li class="breadcrumb-item active" aria-current="page">Profil</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <h1 class="page-title">Profil <span class="text-teal">Perusahaan</span></h1>
            
            <div class="content-text">
                <p>
                    <strong>PT Indo Techno Medic</strong> 
                </p>
                
                <p>
                    PT. INDO TECHNO MEDIC merupakan perusahaan yang bergerak dibidang Perdagangan Barang / Jasa khususnya pengembangan aplikasi SIMRS(Sistem Informasi Manajemen Rumah sakit). Kami telah dipercaya untuk mensupply kebutuhan SIMRS di berbagai Rumah Sakit Pemerintah maupun Rumah sakit Swasta.
                </p>
                <p>
                    Visi kami adalah menciptakan ekosistem kesehatan digital yang transparan dan efisien, sehingga tenaga medis dapat memberikan pelayanan yang lebih maksimal kepada masyarakat.
                </p>
                <img src="<?= base_url('assets/img/integrasi.png'); ?>" class="img-profile my-4" alt="Profil Techno Medic">
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm">
                <h5 class="sidebar-title">Tentang Kami</h5>
                <div class="sidebar-links-wrapper">
                    <a href="<?= site_url('home/tentang_kami'); ?>" class="sidebar-link active">
                        <i class="fas fa-chevron-right small"></i> Profil Perusahaan
                    </a>
                    <a href="<?= site_url('home/sejarah'); ?>" class="sidebar-link">
                        <i class="fas fa-chevron-right small"></i> Sejarah
                    </a>
                    <a href="<?= site_url('home/visi_misi'); ?>" class="sidebar-link">
                        <i class="fas fa-chevron-right small"></i> Visi & Misi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 border-top">
    <p class="fw-bold mb-0">© 2026 PT Indo Techno Medic. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
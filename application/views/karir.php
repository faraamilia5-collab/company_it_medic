<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --med-dark: #1e293b;
            --med-primary: #0d9488;
            --med-secondary: #10b981; 
            --med-bg-soft: #f0fdfa; 
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--med-dark); background-color: #fff; }
        .text-teal { color: var(--med-primary) !important; }
        
        /* NAVBAR */
        .navbar { background: #fff; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
        .navbar-brand img { height: 45px; }
        .nav-link { font-weight: 600; color: var(--med-dark) !important; transition: 0.3s; }
        .nav-link:hover { color: var(--med-primary) !important; }

        /* HERO KARIR */
        .hero-karir {
            padding: 60px 0;
            background: linear-gradient(180deg, #ffffff 0%, var(--med-bg-soft) 100%);
            text-align: center;
        }

        /* JOB LISTING STYLE */
        .job-item {
            padding: 50px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .job-item:last-child { border-bottom: none; }

        .poster-wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: 0.4s;
        }
        .poster-wrapper:hover { transform: scale(1.02); }

        .kriteria-list { list-style: none; padding-left: 0; }
        .kriteria-list li {
            position: relative;
            padding-left: 30px;
            margin-bottom: 12px;
            color: #475569;
        }
        .kriteria-list li::before {
            content: "\f058";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--med-secondary);
        }

        .btn-daftar {
            background: #22c55e;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-daftar:hover {
            background: #16a34a;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(34, 197, 94, 0.2);
        }

        footer { padding: 40px 0; border-top: 1px solid #f1f5f9; text-align: center; }
    </style>
</head>
<body>

<style>
    .nav-link { font-weight: 700; color: #334155 !important; }
    .btn-career-nav {
        border: 2px solid #14b8a6;
        color: #14b8a6 !important;
        border-radius: 50px;
        font-weight: 700;
        padding: 8px 24px;
        text-decoration: none;
        transition: 0.3s;
        display: inline-block;
    }
    .btn-career-nav:hover { background-color: #14b8a6; color: #fff !important; }
</style>

<?php $this->load->view('header'); ?>

<section class="hero-karir">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">Kesempatan <span class="text-teal">Berkarir</span></h1>
        <p class="text-muted mx-auto" style="max-width: 700px;">
            Bergabunglah bersama kami dan jadilah bagian dari tim yang penuh semangat, inovasi, dan peluang tak terbatas untuk berkembang! Bersama, kita wujudkan impian besar dan ciptakan dampak positif bagi dunia kesehatan!
        </p>
    </div>
</section>

<div class="container">
    <div class="job-item">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="poster-wrapper">
                    <img src="<?= base_url('assets/img/programmer.png'); ?>" class="img-fluid" alt="Lowongan Programmer">
                </div>
            </div>
            <div class="col-lg-7">
                <h2 class="fw-bold mb-4">Lowongan <span class="text-teal">Programmer</span></h2>
                <p class="mb-4">Kami sedang membutuhkan tenaga kerja baru sebagai Programmer dengan kriteria:</p>
                
                <ul class="kriteria-list mb-5">
                    <li>Pria/ Wanita min lulusan SMA/SMK.</li>
                    <li>Attitude baik, tekun belajar, kemampuan bekerja dalam tim.</li>
                    <li>Memiliki kemampuan bahasa pemrograman PHP (framework CodeIgniter nilai tambah) dan database MySQL.</li>
                    <li>Paham tentang HTML/CSS/Javascript.</li>
                    <li>Pernah membuat aplikasi berbasis website.</li>
                    <li>Memiliki kemampuan desain (nilai tambah).</li>
                </ul>

                <p class="text-muted small mb-4">Silahkan klik "Daftar Sekarang" untuk mengisi formulir lowongan kerja.</p>
                <a href="<?= site_url('home/daftar_kerja'); ?>" class="btn btn-success px-4 py-2 fw-bold" style="background-color: #10b981; border: none; border-radius: 8px;">
    <i class="fas fa-edit me-2"></i> Daftar Sekarang
</a>
            </div>
        </div>
    </div>

    <div class="job-item">
        <div class="row align-items-center g-5 flex-lg-row-reverse">
            <div class="col-lg-5">
                <div class="poster-wrapper">
                    <img src="<?= base_url('assets/img/marketing.png'); ?>" class="img-fluid" alt="Lowongan Marketing">
                </div>
            </div>
            <div class="col-lg-7">
                <h2 class="fw-bold mb-4">Lowongan <span class="text-teal">Marketing</span></h2>
                <p class="mb-4">Kami sedang membutuhkan tenaga kerja baru sebagai Marketing dengan kriteria:</p>
                
                <ul class="kriteria-list mb-5">
                    <li>Pria/ Wanita min lulusan SMA/SMK.</li>
                    <li>Komunikatif.</li>
                    <li>Bekerja dengan orientasi target.</li>
                    <li>Supel dan Problem Solver.</li>
                    <li>Memiliki kemampuan analisis yang baik, kreatif dan inovatif.</li>
                    <li>Berpengalaman dibidang yang sama diutamakan.</li>
                    <li>Mampu mengoperasikan MS. Office.</li>
                </ul>

                <p class="text-muted small mb-4">Silahkan klik "Daftar Sekarang" untuk mengisi formulir lowongan kerja.</p>
                <a href="https://forms.gle/link-kamu" class="btn-daftar">
                    <i class="fas fa-edit"></i> Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <p class="text-muted small mb-1">© 2026 PT Indo Techno Medic. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
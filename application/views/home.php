<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Techno Medic - One Stop Health Solution</title>
    
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logoIT.png'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --med-primary: #14b8a6; 
            --med-button-green: #22c55e; 
            --med-soft-bg: #f8fafc;
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #000000 !important; background-color: #ffffff; overflow-x: hidden; }

        section, footer { scroll-margin-top: 80px; }
        h1, h2, h3, h4, h5, p, span, li, div { color: #000000 !important; }
        .text-green-web, .text-teal { color: var(--med-primary) !important; }

        /* NAVBAR STYLING */
        .navbar { background: #fff; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
        .nav-link { font-weight: 700; font-size: 0.85rem; color: #000 !important; transition: 0.3s; }
        .nav-link:hover { color: var(--med-primary) !important; }
        
        .dropdown-menu { border-radius: 12px; padding: 10px; border: none; shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .dropdown-item { font-size: 0.85rem; font-weight: 600; padding: 8px 15px; border-radius: 8px; }
        .dropdown-item:hover { background-color: #f0fdfa; color: var(--med-primary); }

        /* HERO SECTION */
        .hero-section { padding: 40px 0 60px 0; background-color: #fff; }
        .hero-title { font-size: 3.5rem; font-weight: 800; line-height: 1.1; margin-bottom: 20px; }
        .hero-desc { font-weight: 600; max-width: 520px; margin-bottom: 30px; line-height: 1.6; }
        
        .btn-coba-green {
            background: var(--med-button-green); color: #fff !important;
            padding: 14px 35px; border-radius: 12px; font-weight: 800;
            text-decoration: none; display: inline-block; box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
        }
        .img-hero { max-width: 480px; width: 100%; height: auto; }

        .platform-card {
            display: flex; align-items: center; gap: 12px;
            padding: 15px; border: 1.5px solid #e2e8f0; border-radius: 12px; transition: 0.3s;
        }
        .platform-card:hover { border-color: var(--med-primary); transform: translateY(-3px); }
        .platform-icon {
            width: 42px; height: 42px; background: #f0fdfa; color: var(--med-primary);
            display: flex; align-items: center; justify-content: center; border-radius: 10px;
        }

        .career-box { padding: 80px 0; text-align: center; background: #fff; }
        
        /* Animation */
        .animate { animation-duration: 0.3s; animation-fill-mode: both; }
        @keyframes slideIn { 0% { transform: translateY(10px); opacity: 0; } 100% { transform: translateY(0); opacity: 1; } }
        .slideIn { animation-name: slideIn; }
    </style>
</head>
<body id="home">

<?php $this->load->view('header'); ?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">One Stop Health <br><span class="text-green-web">Solution System</span></h1>
                <p class="hero-desc">Tim kami akan membantu anda untuk mempermudah pelayanan kesehatan dengan solusi digital yang efektif dan efisien.</p>
                <a href="#epasien" class="btn-coba-green">Coba Sekarang!</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?= base_url('assets/img/doctor.png'); ?>" class="img-hero" alt="Hero Image">
            </div>
        </div>
    </div>
</section>

<section id="tentang-kami" class="py-5 mb-5">
    <div class="container">
        <div class="row g-0 shadow-sm rounded-4 overflow-hidden border">
            <div class="col-lg-7">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.548485202678!2d110.3421591!3d-7.8370163!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a57a1e0000001%3A0x0!2zN8KwNTAnMTMuMyJTIDExMMKwMjAnMzEuOCJF!5e0!3m2!1sid!2sid!4v1700000000000" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="col-lg-5 bg-white d-flex align-items-center p-5">
                <div>
                    <h4 class="fw-bold mb-4">PT. INDO <span class="text-teal">TECHNO MEDIC</span></h4>
                    <p class="text-muted small"><i class="fas fa-map-marker-alt text-teal me-2"></i> Jl. Ringroad Selatan, Menayu Lor, Tirtonirmolo, Kec. Kasihan, Kabupaten Bantul, Daerah Istimewa Yogyakarta</p>
                    <p class="text-muted small"><i class="fas fa-phone-alt text-teal me-2"></i> +62 856-4158-4013</p>
                    <p class="text-muted small"><i class="fas fa-envelope text-teal me-2"></i> info@technomedic.id</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="text-center py-4 border-top">
    <p class="fw-bold mb-0">© 2026 PT Indo Techno Medic. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
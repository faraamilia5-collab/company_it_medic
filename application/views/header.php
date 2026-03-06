<nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= site_url('home'); ?>">
            <img src="<?= base_url('assets/img/logoIT.png'); ?>" height="38">
            <strong style="color: #000; letter-spacing: 0.5px; font-size: 1.25rem;">
                TECHNO <span style="color: #14b8a6;">MEDIC</span>
            </strong>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-3">
                
                <li class="nav-item">
                    <a href="<?= site_url('home'); ?>" class="nav-link fw-bold text-dark">HOME</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" role="button" data-bs-toggle="dropdown">
                        TENTANG
                    </a>
                    <ul class="dropdown-menu border-0 shadow animate slideIn">
                        <li><a class="dropdown-item py-2" href="<?= site_url('home/tentang_kami'); ?>">Profil Perusahaan</a></li>
                        <li><a class="dropdown-item py-2" href="<?= site_url('home/sejarah'); ?>">Sejarah</a></li>
                        <li><a class="dropdown-item py-2" href="<?= site_url('home/visi_misi'); ?>">Visi & Misi</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" id="navbarDropdownLayanan" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        LAYANAN
                    </a>
                    <ul class="dropdown-menu border-0 shadow animate slideIn" aria-labelledby="navbarDropdownLayanan">
                        <li><a class="dropdown-item py-2" href="<?= site_url('home/integrasi'); ?>">Integrasi Platform</a></li>
                        <li><a class="dropdown-item py-2" href="<?= site_url('home/e_pasien'); ?>">E-Pasien</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" role="button" data-bs-toggle="dropdown">
                        INFO
                    </a>
                    <ul class="dropdown-menu border-0 shadow animate slideIn">
                        <li><a class="dropdown-item py-2" href="<?= site_url('home/berita'); ?>">Berita</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold text-dark" href="#" role="button" data-bs-toggle="dropdown">
                        FASILITAS
                    </a>
                    <ul class="dropdown-menu border-0 shadow animate slideIn">
                        <li><a class="dropdown-item py-2" href="<?= site_url('home/fasilitas_pelayanan'); ?>">Fasilitas Pelayanan</a></li>
                        <li><a class="dropdown-item py-2" href="<?= site_url('home/fasilitas_instalasi'); ?>">Fasilitas Instalasi</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 fw-bold" style="color: #14b8a6;" href="<?= site_url('home/unggulan'); ?>">Unggulan</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="<?= site_url('home/galeri'); ?>" class="nav-link fw-bold text-dark">GALERI</a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a href="<?= site_url('home/kesempatan_berkarir'); ?>" class="btn btn-primary px-4 py-2 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-briefcase me-2"></i> Karir
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Reset & Base Styling */
    .nav-link { 
        font-size: 0.85rem; 
        transition: all 0.3s ease;
        letter-spacing: 0.3px;
    }
    .nav-link:hover { 
        color: #14b8a6 !important; 
    }
    
    /* Dropdown Styling */
    .dropdown-menu { 
        border-radius: 15px; 
        min-width: 200px; 
        padding: 12px;
        margin-top: 10px;
    }
    .dropdown-item { 
        font-size: 0.85rem; 
        font-weight: 600; 
        border-radius: 8px;
        padding: 8px 15px;
        transition: 0.2s;
    }
    .dropdown-item:hover { 
        background-color: #f0fdfa; 
        color: #14b8a6; 
        transform: translateX(5px);
    }

    /* Animation */
    .animate { 
        animation-duration: 0.3s; 
        animation-fill-mode: both; 
    }
    @keyframes slideIn {
        0% { transform: translateY(10px); opacity: 0; }
        100% { transform: translateY(0); opacity: 1; }
    }
    .slideIn { animation-name: slideIn; }

    /* Button Karir Custom (Blue) */
    .btn-primary {
        background-color: #0d6efd;
        border: none;
    }
    .btn-primary:hover {
        background-color: #0b5ed7;
        transform: translateY(-2px);
    }
</style>
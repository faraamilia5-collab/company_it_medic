<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="content-card shadow-sm p-4 bg-white rounded-4 border">
                <h2 class="fw-800 mb-4 text-teal">E-Pasien</h2>
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="text-muted mb-4">Akses layanan kesehatan dalam genggaman melalui platform digital terpadu.</p>
                        <ul class="list-unstyled">
                            <?php 
                            $features = ['Pendaftaran Online', 'Jadwal Dokter', 'Ketersediaan Kamar', 'Riwayat Pemeriksaan', 'Riwayat Resep', 'Riwayat Penunjang'];
                            foreach($features as $f): ?>
                            <li class="mb-3 d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-teal"></i> <strong><?= $f; ?></strong>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="<?= base_url('assets/img/mockup_hp.png'); ?>" class="img-fluid" onerror="this.src='https://via.placeholder.com/300x500?text=Mockup+HP'">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm p-4 rounded-4" style="background: #f0fdfa;">
                <h5 class="fw-bold mb-3 border-start border-4 border-teal ps-3">Layanan Kami</h5>
                <a href="<?= site_url('home/integrasi'); ?>" class="sidebar-link d-block p-3 mb-2 rounded-3 bg-white text-dark text-decoration-none border fw-bold text-center">Integrasi Platform</a>
                <a href="<?= site_url('home/e_pasien'); ?>" class="sidebar-link active d-block p-3 rounded-3 bg-teal text-white text-decoration-none fw-bold text-center">E-Pasien</a>
            </div>
        </div>
    </div>
</div>
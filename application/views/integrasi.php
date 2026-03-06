<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="content-card shadow-sm p-4 bg-white rounded-4 border">
                <h2 class="fw-800 mb-2">Layanan <span class="text-teal">Kami</span></h2>
                <h5 class="fw-bold mb-4">Integrasi Platform Kesehatan</h5>
                
                <div class="row g-3">
                    <?php 
                    $platforms = [
                        ['n' => 'BPJS', 'd' => 'VClaim, Antrol, Aplicare'],
                        ['n' => 'SATU SEHAT', 'd' => 'Kunjungan, Resep, Penunjang'],
                        ['n' => 'RS ONLINE', 'd' => 'Update Tempat Tidur'],
                        ['n' => 'LABORATORIUM', 'd' => 'LIS Integration'],
                        ['n' => 'RADIOLOGI', 'd' => 'RIS & PACS Integration'],
                        ['n' => 'PEMBAYARAN', 'd' => 'Virtual Account & QRIS']
                    ];
                    foreach($platforms as $p): ?>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 d-flex align-items-center gap-3 h-100">
                            <div class="text-teal fs-4"><i class="fas fa-sync-alt"></i></div>
                            <div>
                                <h6 class="fw-bold mb-0"><?= $p['n']; ?></h6>
                                <small class="text-muted"><?= $p['d']; ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card shadow-sm p-4 rounded-4" style="background: #f0fdfa;">
                <h5 class="fw-bold mb-3 border-start border-4 border-teal ps-3">Layanan Kami</h5>
                <a href="<?= site_url('home/integrasi'); ?>" class="sidebar-link active d-block p-3 mb-2 rounded-3 bg-teal text-white text-decoration-none fw-bold text-center">Integrasi Platform</a>
                <a href="<?= site_url('home/e_pasien'); ?>" class="sidebar-link d-block p-3 rounded-3 bg-white text-dark text-decoration-none border fw-bold text-center">E-Pasien</a>
            </div>
        </div>
    </div>
</div>
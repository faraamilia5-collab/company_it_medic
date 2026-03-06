<section style="padding: 60px 0; background-color: #fff; font-family: sans-serif;">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; align-items: center; gap: 40px; padding: 0 20px;">
        
        <div style="flex: 1; min-width: 300px;">
            <img src="https://illustrations.popsy.co/blue/online-doctor.svg" alt="Integrasi" style="width: 100%; height: auto;">
        </div>

        <div style="flex: 1.2; min-width: 350px;">
            <h2 style="font-size: 28px; color: #1a202c; margin-bottom: 10px;">Integrasi dengan Berbagai Platform</h2>
            <p style="color: #718096; margin-bottom: 30px;">Sistem kami mendukung sinkronisasi data secara otomatis dengan berbagai layanan kesehatan pemerintah dan swasta.</p>

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <?php 
                $platforms = [
                    ['title' => 'BPJS', 'desc' => 'VClaim, Antrol, Aplicare'],
                    ['title' => 'SATU SEHAT', 'desc' => 'Kunjungan, Resep, Penunjang'],
                    ['title' => 'RS ONLINE', 'desc' => 'Ketersediaan Tempat Tidur'],
                    ['title' => 'TTE', 'desc' => 'Tanda Tangan Elektronik']
                ];
                foreach($platforms as $p): ?>
                <div style="display: flex; gap: 15px; align-items: flex-start;">
                    <div style="width: 40px; height: 40px; background: #ebf8ff; border-radius: 8px; border: 1px solid #bee3f8;"></div>
                    <div>
                        <h4 style="margin: 0; font-size: 14px; color: #2b6cb0;"><?= $p['title'] ?></h4>
                        <p style="margin: 0; font-size: 12px; color: #a0aec0;"><?= $p['desc'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
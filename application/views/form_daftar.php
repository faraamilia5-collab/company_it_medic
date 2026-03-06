<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .form-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-submit { background-color: #14b8a6; border: none; color: white; font-weight: bold; width: 100%; padding: 12px; border-radius: 8px; transition: 0.3s; }
        .btn-submit:hover { background-color: #0d9488; }
        .form-label { font-weight: 600; color: #475569; }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container shadow-sm">
        <div class="text-center mb-4">
            <img src="<?= base_url('assets/img/logoIT.png'); ?>" height="50" class="mb-2">
            <h4 class="fw-bold">Formulir Lamaran Kerja</h4>
            <p class="text-muted">Posisi: Programmer</p>
        </div>

        <form action="#" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" placeholder="Masukkan nama sesuai KTP" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Aktif</label>
                <input type="email" class="form-control" placeholder="contoh@email.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp</label>
                <input type="tel" class="form-control" placeholder="0812xxxx" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Upload CV (PDF)</label>
                <input type="file" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Pesan / Portofolio (Opsional)</label>
                <textarea class="form-control" rows="3" placeholder="Tuliskan link portofolio atau pesan singkat..."></textarea>
            </div>

            <button type="submit" class="btn btn-submit mt-3">Kirim Lamaran Sekarang</button>
            <div class="text-center mt-3">
                <a href="<?= site_url('home/kesempatan_berkarir'); ?>" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
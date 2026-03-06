<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - Techno Medic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .contact-header { background: #14b8a6; color: white; padding: 60px 0 100px 0; text-align: center; }
        
        .main-card {
            background: white;
            border-radius: 20px;
            margin-top: -60px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            border: none;
        }

        .contact-box {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f0fdfa;
            border-radius: 12px;
            margin-bottom: 15px;
            text-decoration: none;
            color: #333;
            transition: 0.3s;
        }
        .contact-box:hover { background: #e6fffa; transform: translateX(5px); }
        .icon-circle {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #14b8a6;
            margin-right: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        /* Desain Maps Kecil */
        .map-wrapper {
            height: 100%;
            min-height: 300px;
            border-radius: 15px;
            overflow: hidden;
        }
    </style>
</head>
<body>

<div class="contact-header">
    <div class="container">
        <h2 class="fw-bold">Kontak Kami</h2>
        <p class="opacity-75">Titik lokasi presisi PT. Indo Techno Medic</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card main-card">
                <div class="card-body p-4 p-md-5">
                    <div class="row g-4">
                        <div class="col-md-5">
                            <h4 class="fw-bold mb-4">Informasi</h4>
                            
                            <a href="https://wa.me/6285641584013" class="contact-box">
                                <div class="icon-circle"><i class="fab fa-whatsapp"></i></div>
                                <div>
                                    <div class="fw-bold small">WhatsApp</div>
                                    <div class="text-muted small">0856-4158-4013</div>
                                </div>
                            </a>

                            <div class="contact-box">
                                <div class="icon-circle"><i class="fas fa-envelope"></i></div>
                                <div>
                                    <div class="fw-bold small">Email Support</div>
                                    <div class="text-muted small">info@technomedic.id</div>
                                </div>
                            </div>

                            <div class="contact-box">
                                <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <div class="fw-bold small">Lokasi</div>
                                    <div class="text-muted small">Jl. Ringroad Selatan, Menayu Lor, Tirtonirmolo, Kec. Kasihan, Kabupaten Bantul, Daerah Istimewa Yogyakarta</div>
                                </div>
                            </div>
                            
                            <p class="text-muted small mt-3">
                                <i class="fas fa-info-circle me-1"></i> Jam Operasional:<br>
                                Senin - Jumat: 08.00 – 16.00 WIB
                            </p>
                        </div>

                        <div class="col-md-7">
                            <div class="map-wrapper shadow-sm border">
                              <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.5641!2d110.3347923!3d-7.8353419!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7af7be69a0c55d%3A0x4aae052d50c1fb86!2sPT.%20INDO%20TECHNO%20MEDIC!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
    width="100%" 
    height="500" 
    style="border:0; border-radius: 15px;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade">
</iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
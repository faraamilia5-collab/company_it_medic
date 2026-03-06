<footer style="background-color: #0f172a; color: #f8fafc; padding: 70px 0 30px 0; margin-top: 60px; border-top: 4px solid #14b8a6;">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <h3 class="fw-bold mb-4" style="color: #14b8a6; letter-spacing: -1px;">Techno Medic</h3>
                <p style="font-size: 0.95rem; line-height: 1.8; color: #94a3b8;">
                    Inovasi teknologi untuk solusi kesehatan masa depan. Kami berdedikasi untuk memberikan layanan IT terbaik bagi instansi medis di seluruh Indonesia.
                </p>
                <div class="mt-4">
                    <a href="#" class="text-decoration-none me-3" style="color: #14b8a6;"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-decoration-none me-3" style="color: #14b8a6;"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-decoration-none" style="color: #14b8a6;"><i class="fab fa-linkedin fa-lg"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 offset-lg-1">
                <h6 class="text-white fw-bold mb-4">Perusahaan</h6>
                <ul class="list-unstyled">
                    <li class="mb-3"><a href="<?= site_url('home'); ?>" class="text-decoration-none" style="color: #94a3b8; transition: 0.3s;" onmouseover="this.style.color='#14b8a6'" onmouseout="this.style.color='#94a3b8'">Beranda</a></li>
                    <li class="mb-3"><a href="<?= site_url('home/tentang_kami'); ?>" class="text-decoration-none" style="color: #94a3b8; transition: 0.3s;" onmouseover="this.style.color='#14b8a6'" onmouseout="this.style.color='#94a3b8'">Tentang Kami</a></li>
                    <li class="mb-3"><a href="<?= site_url('home/hubungi_kami'); ?>" class="text-decoration-none" style="color: #94a3b8; transition: 0.3s;" onmouseover="this.style.color='#14b8a6'" onmouseout="this.style.color='#94a3b8'">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="col-lg-5 col-md-12">
                <h6 class="text-white fw-bold mb-4">Kantor Kami</h6>
                <div class="d-flex mb-3">
                    <i class="fas fa-map-marker-alt mt-1 me-3" style="color: #14b8a6;"></i>
                    <p style="color: #94a3b8; font-size: 0.9rem;">Jl. Ringroad Selatan, Menayu Lor, Tirtonirmolo, Kec. Kasihan, Bantul, DIY 55184</p>
                </div>
                <div class="d-flex mb-3">
                    <i class="fas fa-phone-alt mt-1 me-3" style="color: #14b8a6;"></i>
                    <p style="color: #94a3b8; font-size: 0.9rem;">0856-4158-4013</p>
                </div>
                <div class="d-flex">
                    <i class="fas fa-envelope mt-1 me-3" style="color: #14b8a6;"></i>
                    <p style="color: #94a3b8; font-size: 0.9rem;">info@technomedic.id</p>
                </div>
            </div>
        </div>

        <hr style="border-color: rgba(148, 163, 184, 0.1); margin: 50px 0 25px 0;">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0" style="font-size: 0.85rem; color: #64748b;">&copy; 2026 PT. Indo Techno Medic. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<div id="chatbot-container" style="position: fixed; bottom: 25px; right: 25px; z-index: 9999;">
    <button onclick="toggleChat()" style="background: #14b8a6; border: none; width: 60px; height: 60px; border-radius: 50%; color: white; box-shadow: 0 8px 20px rgba(20, 184, 166, 0.3); cursor: pointer; transition: 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
        <i class="fas fa-comment-dots" style="font-size: 26px;"></i>
    </button>

    <div id="chatWindow" style="display: none; position: absolute; bottom: 80px; right: 0; width: 340px; height: 480px; background: white; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); overflow: hidden; flex-direction: column;">
        <div style="background: #14b8a6; color: white; padding: 20px; font-weight: bold; display: flex; justify-content: space-between; align-items: center;">
            <div class="d-flex align-items-center">
                <div style="width: 10px; height: 10px; background: #4ade80; border-radius: 50%; margin-right: 10px;"></div>
                <span>Techno Medic AI</span>
            </div>
            <span onclick="toggleChat()" style="cursor: pointer; font-size: 24px;">&times;</span>
        </div>
        <div style="flex: 1; padding: 20px; background: #fdfdfd; overflow-y: auto;" id="chatBody">
            <div style="background: #f1f5f9; padding: 12px 16px; border-radius: 15px 15px 15px 0; font-size: 13px; margin-bottom: 15px; color: #334155; line-height: 1.5;">
                Halo! 👋 <br>Saya asisten AI Techno Medic. Ada yang bisa saya bantu terkait layanan IT kesehatan kami?
            </div>
        </div>
        <div style="padding: 15px; border-top: 1px solid #f1f5f9; display: flex; background: white;">
            <input type="text" id="chatInput" placeholder="Tulis pesan..." style="flex: 1; border: none; outline: none; padding: 8px; font-size: 14px;" onkeypress="if(event.key === 'Enter') sendMessage()">
            <button onclick="sendMessage()" style="background: none; border: none; color: #14b8a6; cursor: pointer; padding: 0 10px;">
                <i class="fas fa-paper-plane fa-lg"></i>
            </button>
        </div>
    </div>
</div>

<script>
function toggleChat() {
    const win = document.getElementById('chatWindow');
    win.style.display = (win.style.display === 'none' || win.style.display === '') ? 'flex' : 'none';
}

function sendMessage() {
    const input = document.getElementById('chatInput');
    const body = document.getElementById('chatBody');
    const userMsg = input.value.trim();

    if(userMsg !== "") {
        // Tampilkan pesan User
        body.innerHTML += `<div style="background: #14b8a6; color: white; padding: 12px 16px; border-radius: 15px 15px 0 15px; font-size: 13px; margin-bottom: 15px; align-self: flex-end; margin-left: auto; max-width: 85%; box-shadow: 0 2px 5px rgba(20,184,166,0.2);">${userMsg}</div>`;
        
        input.value = "";
        body.scrollTop = body.scrollHeight;

        // Logika Jawaban AI
        setTimeout(() => {
            let reply = "";
            const msg = userMsg.toLowerCase();

            if (msg.includes("alamat") || msg.includes("lokasi") || msg.includes("kantor")) {
                reply = "Kantor PT. Indo Techno Medic berlokasi di Jl. Ringroad Selatan, Menayu Lor, Tirtonirmolo, Kec. Kasihan, Bantul, DIY 55184.😊";
            } else if (msg.includes("kontak") || msg.includes("wa") || msg.includes("nomor") || msg.includes("telp")) {
                reply = "Anda bisa menghubungi tim kami melalui WhatsApp di nomor 0856-4158-4013 atau email ke info@technomedic.id.";
            } else if (msg.includes("layanan") || msg.includes("produk") || msg.includes("fitur") || msg.includes("simrs")) {
                reply = "Kami menyediakan solusi IT Kesehatan seperti SIMRS terintegrasi, integrasi SatuSehat Kemenkes, dan sistem pendaftaran online yang efisien.";
            } else if (msg.includes("visi") || msg.includes("misi")) {
                reply = "Visi kami adalah menjadi mitra teknologi utama untuk digitalisasi kesehatan Indonesia yang aman dan berkelanjutan.";
            } else if (msg.includes("harga") || msg.includes("biaya")) {
                reply = "Untuk informasi biaya, kami perlu menyesuaikan dengan skala kebutuhan faskes Anda. Silakan tinggalkan nomor WA Anda agar tim kami bisa mengirimkan penawaran.";
            } else if (msg.includes("halo") || msg.includes("p") || msg.includes("hi")) {
                reply = "Halo! Ada yang bisa saya bantu mengenai sistem informasi kesehatan?";
            } else {
                reply = "Terima kasih informasinya. Ada lagi yang bisa saya bantu mengenai layanan Techno Medic?";
            }

            body.innerHTML += `<div style="background: #f1f5f9; padding: 12px 16px; border-radius: 15px 15px 15px 0; font-size: 13px; margin-bottom: 15px; color: #334155; max-width: 85%;">${reply}</div>`;
            body.scrollTop = body.scrollHeight;
        }, 800);
    }
}
</script>
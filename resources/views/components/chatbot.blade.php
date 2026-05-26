{{--
    resources/views/components/chatbot.blade.php
    Chatbot Rule-Based — GRATIS, tanpa API key
    Tambahkan @include('components.chatbot') di layouts/app.blade.php sebelum </body>
--}}

<style>
#chatbot-widget {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
    font-family: 'Inter', sans-serif;
}
#chatbot-toggle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2563EB, #1D4ED8);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 32px rgba(37,99,235,0.35);
    transition: all 0.3s;
    position: relative;
}
#chatbot-toggle:hover { transform: scale(1.1); }
#chatbot-toggle svg { width: 28px; height: 28px; }
#chatbot-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #EF4444;
    color: white;
    font-size: 11px;
    font-weight: 700;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
    animation: badgePulse 2s infinite;
}
@keyframes badgePulse {
    0%,100% { transform: scale(1); }
    50%      { transform: scale(1.2); }
}
#chatbot-box {
    width: 360px;
    height: 540px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    margin-bottom: 12px;
    border: 1px solid #E2E8F0;
    animation: slideUp 0.3s ease;
}
@keyframes slideUp {
    from { opacity:0; transform:translateY(20px); }
    to   { opacity:1; transform:translateY(0); }
}
.hidden-chat { display: none !important; }

/* Header */
#chatbot-header {
    background: linear-gradient(135deg, #2563EB, #1D4ED8);
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}
.chat-avatar {
    width: 42px; height: 42px; border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
}
.chat-header-name { color:white; font-weight:700; font-size:15px; line-height:1.2; }
.chat-header-status { color:rgba(255,255,255,0.8); font-size:12px; display:flex; align-items:center; gap:5px; margin-top:2px; }
.status-dot { width:7px; height:7px; border-radius:50%; background:#4ADE80; animation:pulse 2s infinite; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }
#chatbot-close {
    background:rgba(255,255,255,0.15); border:none; color:white;
    width:32px; height:32px; border-radius:50%; cursor:pointer;
    font-size:16px; display:flex; align-items:center; justify-content:center;
    transition:background .2s; margin-left:auto;
}
#chatbot-close:hover { background:rgba(255,255,255,0.25); }

/* Messages */
#chatbot-messages {
    flex:1; overflow-y:auto; padding:16px;
    display:flex; flex-direction:column; gap:12px;
    background:#F8FAFC; scroll-behavior:smooth;
}
#chatbot-messages::-webkit-scrollbar { width:4px; }
#chatbot-messages::-webkit-scrollbar-thumb { background:#CBD5E1; border-radius:2px; }
.msg-bot { display:flex; align-items:flex-end; gap:8px; max-width:88%; align-self:flex-start; }
.msg-bot-avatar {
    width:28px; height:28px; border-radius:50%;
    background:linear-gradient(135deg,#2563EB,#1D4ED8);
    display:flex; align-items:center; justify-content:center;
    font-size:13px; flex-shrink:0;
}
.msg-bot-bubble {
    background:white; border:1px solid #E2E8F0;
    border-radius:16px 16px 16px 4px;
    padding:10px 14px; font-size:13.5px;
    color:#1E293B; line-height:1.65;
    box-shadow:0 1px 4px rgba(0,0,0,0.06);
}
.msg-user { display:flex; justify-content:flex-end; max-width:85%; align-self:flex-end; }
.msg-user-bubble {
    background:linear-gradient(135deg,#2563EB,#1D4ED8);
    color:white; border-radius:16px 16px 4px 16px;
    padding:10px 14px; font-size:13.5px; line-height:1.65;
}
.quick-replies { display:flex; flex-wrap:wrap; gap:6px; margin-top:8px; }
.qr-btn {
    background:white; border:1.5px solid #BFDBFE; color:#2563EB;
    padding:5px 12px; border-radius:50px; font-size:12px;
    font-weight:600; cursor:pointer; transition:all .2s; white-space:nowrap;
    font-family:inherit;
}
.qr-btn:hover { background:#EFF6FF; border-color:#2563EB; transform:translateY(-1px); }

/* Typing */
.typing-indicator { display:flex; align-items:flex-end; gap:8px; align-self:flex-start; }
.typing-dots {
    background:white; border:1px solid #E2E8F0;
    border-radius:16px 16px 16px 4px;
    padding:12px 16px; display:flex; gap:4px; align-items:center;
}
.typing-dot { width:7px; height:7px; border-radius:50%; background:#94A3B8; animation:bounce 1.2s infinite; }
.typing-dot:nth-child(2) { animation-delay:.2s; }
.typing-dot:nth-child(3) { animation-delay:.4s; }
@keyframes bounce { 0%,60%,100%{transform:translateY(0)} 30%{transform:translateY(-6px)} }

/* Input */
#chatbot-input-area { padding:12px 16px; border-top:1px solid #E2E8F0; background:white; flex-shrink:0; }
.input-wrapper {
    display:flex; align-items:center; gap:8px;
    background:#F8FAFC; border:1.5px solid #E2E8F0;
    border-radius:50px; padding:8px 8px 8px 16px;
    transition:border-color .2s;
}
.input-wrapper:focus-within { border-color:#2563EB; }
#chatbot-input {
    flex:1; border:none; background:transparent;
    outline:none; font-size:13.5px; color:#1E293B; font-family:inherit;
}
#chatbot-input::placeholder { color:#94A3B8; }
#chatbot-send {
    width:36px; height:36px; border-radius:50%;
    background:linear-gradient(135deg,#2563EB,#1D4ED8);
    border:none; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    transition:all .2s; flex-shrink:0;
}
#chatbot-send:hover { transform:scale(1.08); }
#chatbot-send svg { width:16px; height:16px; }
.chat-footer { text-align:center; font-size:11px; color:#94A3B8; margin-top:6px; }

@media(max-width:480px) {
    #chatbot-box { width:calc(100vw - 32px); height:70vh; }
    #chatbot-widget { bottom:16px; right:16px; }
}
</style>

{{-- Widget --}}
<div id="chatbot-widget">

    {{-- Chat Box --}}
    <div id="chatbot-box" class="hidden-chat">

        {{-- Header --}}
        <div id="chatbot-header">
            <div class="chat-avatar">🤖</div>
            <div>
                <div class="chat-header-name">Poroz Institut Assistant</div>
                <div class="chat-header-status">
                    <div class="status-dot"></div>
                    Online · Balas otomatis
                </div>
            </div>
            <button id="chatbot-close" onclick="toggleChat()">✕</button>
        </div>

        {{-- Messages --}}
        <div id="chatbot-messages" id="chatbot-messages"></div>

        {{-- Input --}}
        <div id="chatbot-input-area">
            <div class="input-wrapper">
                <input type="text" id="chatbot-input"
                       placeholder="Ketik pertanyaan kamu..."
                       maxlength="300"
                       onkeydown="if(event.key==='Enter'){event.preventDefault();sendMessage();}">
                <button id="chatbot-send" onclick="sendMessage()">
                    <svg fill="none" stroke="white" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </div>
            <div class="chat-footer">💬 Poroz Institut Support · Gratis 24/7</div>
        </div>
    </div>

    {{-- Toggle Button --}}
    <div style="position:relative;display:inline-block">
        <button id="chatbot-toggle" onclick="toggleChat()">
            <svg id="icon-chat" fill="none" stroke="white" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            <svg id="icon-close" fill="none" stroke="white" viewBox="0 0 24 24" style="display:none">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <div id="chatbot-badge">1</div>
    </div>
</div>

<script>
// ══════════════════════════════════════════════════════════
// DATABASE JAWABAN — Tambahkan / ubah sesuai kebutuhan
// ══════════════════════════════════════════════════════════
const botRules = [

    // ── SALAM ──────────────────────────────────────────
    {
        keywords: ['halo','hai','hello','hi','selamat','hei','pagi','siang','malam'],
        reply: `Halo! 👋 Selamat datang di <strong>Poroz Instutut</strong>!<br>
                Saya siap membantu kamu. Ada yang bisa saya bantu?`,
        quickReplies: ['📚 Lihat kursus', '💳 Cara pembayaran', '🏆 Info sertifikat', '❓ Bantuan lainnya']
    },

    // ── KURSUS ─────────────────────────────────────────
    {
        keywords: ['kursus','pelatihan','belajar','materi','tersedia','ada apa','daftar kursus','kelas'],
        reply: `📚 <strong>Kursus yang tersedia di Poroz Instutut:</strong><br><br>
                🐍 Python Data Science — <strong>Rp 499.000</strong><br>
                🎨 UI/UX Design Figma — <strong>Rp 399.000</strong><br>
                📱 Digital Marketing — <strong>Rp 349.000</strong><br>
                ⚛️ Web Dev React & Node.js — <strong>Rp 599.000</strong><br>
                🔐 Cybersecurity — <strong>Rp 549.000</strong><br>
                💼 Akuntansi & Bisnis — <strong>Rp 299.000</strong><br><br>
                Klik menu <strong>Pelatihan</strong> untuk detail lengkap!`,
        quickReplies: ['🛒 Cara beli kursus', '💳 Cara bayar', '🏆 Dapat sertifikat']
    },

    // ── HARGA ──────────────────────────────────────────
    {
        keywords: ['harga','biaya','berapa','tarif','murah','mahal','diskon','promo'],
        reply: `💰 <strong>Harga kursus Poroz Instutut:</strong><br><br>
                • Python Data Science: <strong>Rp 499.000</strong> <s style="color:#94A3B8">Rp 799.000</s><br>
                • UI/UX Design: <strong>Rp 399.000</strong> <s style="color:#94A3B8">Rp 599.000</s><br>
                • Digital Marketing: <strong>Rp 349.000</strong> <s style="color:#94A3B8">Rp 549.000</s><br>
                • Web Dev Full Stack: <strong>Rp 599.000</strong> <s style="color:#94A3B8">Rp 899.000</s><br>
                • Cybersecurity: <strong>Rp 549.000</strong> <s style="color:#94A3B8">Rp 799.000</s><br><br>
                ✅ Garansi uang kembali <strong>30 hari</strong>!`,
        quickReplies: ['🛒 Cara beli', '💳 Cara bayar']
    },

    // ── CARA BELI ──────────────────────────────────────
    {
        keywords: ['beli','daftar kursus','beli kursus','cara beli','pesan','akses','ikut'],
        reply: `🛒 <strong>Cara beli kursus Poroz Instutut:</strong><br><br>
                1️⃣ Daftar / Login ke akun Poroz Instutut<br>
                2️⃣ Pilih kursus yang kamu inginkan<br>
                3️⃣ Klik tombol <strong>"Beli Sekarang"</strong><br>
                4️⃣ Pilih bank transfer & transfer pembayaran<br>
                5️⃣ Upload bukti transfer<br>
                6️⃣ Tunggu verifikasi admin <strong>1-3 jam kerja</strong><br>
                7️⃣ Akses kursus langsung aktif! ✅`,
        quickReplies: ['💳 Cara pembayaran', '🏦 Rekening bank', '⏰ Berapa lama verifikasi']
    },

    // ── PEMBAYARAN ─────────────────────────────────────
    {
        keywords: ['bayar','pembayaran','transfer','payment','rekening','bank','cara bayar'],
        reply: `💳 <strong>Metode Pembayaran Poroz Instutut:</strong><br><br>
                🏦 Transfer Bank tersedia:<br>
                • <strong>BCA</strong> — 8888-0012-3456<br>
                • <strong>Mandiri</strong> — 1230-0056-7890<br>
                • <strong>BNI</strong> — 0001-2345-678<br>
                • <strong>BRI</strong> — 1234-5678-9012<br><br>
                📌 A.n. <strong>Poroz Instutut Indonesia</strong><br><br>
                Setelah transfer, upload bukti di halaman pembayaran.`,
        quickReplies: ['⏰ Lama verifikasi', '❓ Bukti transfer', '📞 Hubungi admin']
    },

    // ── VERIFIKASI ─────────────────────────────────────
    {
        keywords: ['verifikasi','lama','berapa lama','kapan aktif','proses','konfirmasi'],
        reply: `⏰ <strong>Waktu Verifikasi Pembayaran:</strong><br><br>
                Admin akan memverifikasi pembayaran kamu dalam:<br>
                ✅ <strong>1-3 jam kerja</strong> (Senin-Jumat, 08.00-17.00 WIB)<br><br>
                📌 Pastikan:<br>
                • Transfer tepat sesuai nominal<br>
                • Upload foto bukti transfer yang jelas<br>
                • Foto tidak blur dan terbaca<br><br>
                Setelah diverifikasi, akses kursus langsung aktif otomatis! 🎉`,
        quickReplies: ['📞 Hubungi admin', '💳 Cara bayar']
    },

    // ── SERTIFIKAT ─────────────────────────────────────
    {
        keywords: ['sertifikat','certificate','ijazah','bukti','lulus','kelulusan'],
        reply: `🏆 <strong>Info Sertifikat Poroz Instutut:</strong><br><br>
                📋 Cara mendapat sertifikat:<br>
                1️⃣ Selesaikan semua materi video<br>
                2️⃣ Ikuti ujian akhir<br>
                3️⃣ Lulus dengan nilai <strong>minimal 75%</strong><br>
                4️⃣ Admin akan upload sertifikat PDF<br>
                5️⃣ Download dari menu <strong>Dashboard → Sertifikat</strong><br><br>
                🎓 Sertifikat memiliki <strong>nomor unik</strong> yang bisa diverifikasi!`,
        quickReplies: ['📋 Info ujian', '📚 Lihat kursus']
    },

    // ── UJIAN ──────────────────────────────────────────
    {
        keywords: ['ujian','test','tes','exam','soal','nilai','passing','lulus ujian'],
        reply: `📋 <strong>Info Ujian Poroz Instutut:</strong><br><br>
                • Format: <strong>Pilihan ganda</strong><br>
                • Durasi: <strong>30 menit</strong><br>
                • Nilai minimum lulus: <strong>75%</strong><br>
                • Bisa diulang jika tidak lulus ✅<br><br>
                💡 Tips: Tonton semua video materi dulu sebelum mengerjakan ujian untuk hasil terbaik!`,
        quickReplies: ['🏆 Info sertifikat', '📚 Lihat kursus']
    },

    // ── VIDEO / MATERI ─────────────────────────────────
    {
        keywords: ['video','download','unduh','streaming','tonton','materi','pdf','modul'],
        reply: `🎬 <strong>Info Materi Pembelajaran:</strong><br><br>
                📹 <strong>Video:</strong><br>
                • Streaming HD berkualitas tinggi<br>
                • ❌ Tidak bisa didownload (proteksi konten)<br>
                • Bisa ditonton berkali-kali selama punya akses<br><br>
                📄 <strong>PDF Modul:</strong><br>
                • Bisa dibuka dan didownload<br>
                • Tersedia di halaman pembelajaran<br><br>
                ✅ Akses materi <strong>seumur hidup</strong> setelah beli!`,
        quickReplies: ['📚 Lihat kursus', '🛒 Cara beli']
    },

    // ── DAFTAR / REGISTER ──────────────────────────────
    {
        keywords: ['daftar','register','registrasi','buat akun','sign up','bergabung','mulai'],
        reply: `✍️ <strong>Cara Daftar di Poroz Instutut:</strong><br><br>
                1️⃣ Klik tombol <strong>"Daftar Gratis"</strong> di pojok kanan atas<br>
                2️⃣ Isi nama lengkap, email, dan password<br>
                3️⃣ Setujui syarat & ketentuan<br>
                4️⃣ Klik <strong>"Buat Akun Gratis"</strong><br>
                5️⃣ Langsung masuk ke dashboard! ✅<br><br>
                🎉 Pendaftaran <strong>GRATIS</strong>, tanpa biaya apapun!`,
        quickReplies: ['📚 Lihat kursus', '🛒 Cara beli kursus']
    },

    // ── LOGIN ──────────────────────────────────────────
    {
        keywords: ['login','masuk','lupa password','password','akun','sign in'],
        reply: `🔑 <strong>Cara Login Poroz Instutut:</strong><br><br>
                1️⃣ Klik tombol <strong>"Masuk"</strong> di navbar<br>
                2️⃣ Masukkan email dan password kamu<br>
                3️⃣ Klik <strong>"Masuk ke Akun"</strong><br><br>
                🔒 <strong>Lupa password?</strong><br>
                Klik link "Lupa password?" di halaman login, masukkan email kamu, dan ikuti instruksi reset password.`,
        quickReplies: ['📞 Hubungi admin', '✍️ Cara daftar']
    },

    // ── GARANSI ────────────────────────────────────────
    {
        keywords: ['garansi','refund','uang kembali','kembalikan','cancel','batal'],
        reply: `🛡️ <strong>Garansi Poroz Instutut:</strong><br><br>
                ✅ Garansi uang kembali <strong>30 hari</strong> tanpa syarat!<br><br>
                📌 Ketentuan refund:<br>
                • Ajukan dalam 30 hari setelah pembelian<br>
                • Hubungi admin dengan bukti pembayaran<br>
                • Proses refund 3-5 hari kerja<br><br>
                Untuk pengajuan refund, hubungi admin kami.`,
        quickReplies: ['📞 Hubungi admin', '📚 Lihat kursus']
    },

    // ── INSTRUKTUR ─────────────────────────────────────
    {
        keywords: ['instruktur','pengajar','guru','mentor','siapa yang','pengalaman'],
        reply: `👨‍🏫 <strong>Instruktur Poroz Instutut:</strong><br><br>
                Semua instruktur kami adalah <strong>praktisi industri aktif</strong> dengan:<br>
                ✅ Pengalaman minimal 5 tahun<br>
                ✅ Berpengalaman mengajar<br>
                ✅ Materi relevan dengan kebutuhan industri<br><br>
                🌟 Beberapa instruktur kami:<br>
                • Dr. Budi Santoso (Data Science)<br>
                • Citra Dewi (UI/UX Design)<br>
                • Eko Prasetya (Digital Marketing)<br>
                • Fajri Hidayat (Web Development)`,
        quickReplies: ['📚 Lihat kursus', '🛒 Cara beli']
    },

    // ── HUBUNGI ADMIN ──────────────────────────────────
    {
        keywords: ['admin','hubungi','kontak','contact','bantuan','help','support','cs','customer'],
        reply: `📞 <strong>Hubungi Admin Poroz Instutut:</strong><br><br>
                Untuk bantuan lebih lanjut:<br>
                📧 Email: <strong>admin@porozinstutut.id</strong><br>
                💬 Chat langsung dengan admin melalui dashboard<br>
                ⏰ Jam operasional: Senin-Jumat, 08.00-17.00 WIB<br><br>
                Admin kami siap membantu kamu! 😊`,
        quickReplies: ['💳 Cara bayar', '🏆 Info sertifikat', '📚 Lihat kursus']
    },

    // ── TERIMA KASIH ───────────────────────────────────
    {
        keywords: ['terima kasih','makasih','thanks','thank','oke','ok','baik','siap','mantap','keren'],
        reply: `😊 Sama-sama! Senang bisa membantu kamu.<br><br>
                Jika ada pertanyaan lain, jangan ragu untuk bertanya ya! 
                Semangat belajarnya! 🚀📚`,
        quickReplies: ['📚 Lihat kursus', '🛒 Cara beli kursus']
    },

    // ── SELAMAT ────────────────────────────────────────
    {
        keywords: ['lulus','selesai','berhasil','sukses','done','selamat'],
        reply: `🎉 <strong>Selamat ya!</strong><br><br>
                Pencapaian yang luar biasa! Terus semangat belajar dan tingkatkan skill kamu.<br><br>
                🏆 Jangan lupa cek sertifikat kamu di <strong>Dashboard → Sertifikat</strong>!`,
        quickReplies: ['🏆 Info sertifikat', '📚 Kursus lainnya']
    },
];

// Pesan default jika tidak ada yang cocok
const defaultReplies = [
    `Maaf, saya kurang memahami pertanyaan kamu. 😅<br>
     Coba tanyakan dengan kata kunci lain, atau pilih topik di bawah:`,
    `Hmm, saya belum bisa menjawab itu. 🤔<br>
     Coba hubungi admin kami untuk bantuan lebih lanjut!`,
    `Pertanyaan yang menarik! Tapi saya belum punya jawabannya. 😊<br>
     Silakan hubungi admin kami untuk informasi lebih detail.`,
];

const defaultQuickReplies = ['📚 Lihat kursus', '💳 Cara bayar', '🏆 Sertifikat', '📞 Hubungi admin'];

// ══════════════════════════════════════════════════════════
// LOGIKA CHATBOT
// ══════════════════════════════════════════════════════════
let chatOpen = false;

// Inisialisasi pesan sambutan
window.addEventListener('DOMContentLoaded', function() {
    addBotMessage(
        `Halo! 👋 Selamat datang di <strong>Poroz Instutut</strong>!<br>
         Saya siap membantu kamu 24/7. Ada yang bisa saya bantu?`,
        ['📚 Lihat kursus', '💳 Cara pembayaran', '🏆 Info sertifikat', '✍️ Cara daftar', '📞 Hubungi admin']
    );
});

function toggleChat() {
    chatOpen = !chatOpen;
    const box   = document.getElementById('chatbot-box');
    const ic    = document.getElementById('icon-chat');
    const ix    = document.getElementById('icon-close');
    const badge = document.getElementById('chatbot-badge');

    if (chatOpen) {
        box.classList.remove('hidden-chat');
        ic.style.display    = 'none';
        ix.style.display    = 'block';
        badge.style.display = 'none';
        scrollBottom();
        setTimeout(() => document.getElementById('chatbot-input').focus(), 300);
    } else {
        box.classList.add('hidden-chat');
        ic.style.display = 'block';
        ix.style.display = 'none';
    }
}

function sendMessage() {
    const input = document.getElementById('chatbot-input');
    const text  = input.value.trim();
    if (!text) return;
    input.value = '';

    // Tampilkan pesan user
    addUserMessage(text);

    // Proses jawaban dengan delay (terasa lebih natural)
    showTyping();
    const delay = 600 + Math.random() * 600;
    setTimeout(() => {
        hideTyping();
        const result = findAnswer(text);
        addBotMessage(result.reply, result.quickReplies);
    }, delay);
}

function sendQuick(text) {
    document.getElementById('chatbot-input').value = text;
    sendMessage();
}

// Cari jawaban berdasarkan kata kunci
function findAnswer(text) {
    const lower = text.toLowerCase()
                      .replace(/[?!.,]/g, '')
                      .trim();

    for (const rule of botRules) {
        for (const kw of rule.keywords) {
            if (lower.includes(kw.toLowerCase())) {
                return { reply: rule.reply, quickReplies: rule.quickReplies || [] };
            }
        }
    }

    // Default reply jika tidak ada yang cocok
    const idx     = Math.floor(Math.random() * defaultReplies.length);
    return { reply: defaultReplies[idx], quickReplies: defaultQuickReplies };
}

// Tambah pesan bot
function addBotMessage(text, quickReplies = []) {
    const container = document.getElementById('chatbot-messages');
    const div       = document.createElement('div');
    div.className   = 'msg-bot';

    let qrHtml = '';
    if (quickReplies.length) {
        qrHtml = `<div class="quick-replies">
            ${quickReplies.map(q => `<button class="qr-btn" onclick="sendQuick('${q.replace(/['"]/g,'')}')">${q}</button>`).join('')}
        </div>`;
    }

    div.innerHTML = `
        <div class="msg-bot-avatar">🤖</div>
        <div>
            <div class="msg-bot-bubble">${text}</div>
            ${qrHtml}
        </div>
    `;
    container.appendChild(div);
    scrollBottom();
}

// Tambah pesan user
function addUserMessage(text) {
    const container = document.getElementById('chatbot-messages');
    const div       = document.createElement('div');
    div.className   = 'msg-user';
    div.innerHTML   = `<div class="msg-user-bubble">${escHtml(text)}</div>`;
    container.appendChild(div);
    scrollBottom();
}

// Typing indicator
function showTyping() {
    const container = document.getElementById('chatbot-messages');
    const div       = document.createElement('div');
    div.id          = 'typing-ind';
    div.className   = 'typing-indicator';
    div.innerHTML   = `
        <div class="msg-bot-avatar">🤖</div>
        <div class="typing-dots">
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        </div>`;
    container.appendChild(div);
    scrollBottom();
}
function hideTyping() {
    const el = document.getElementById('typing-ind');
    if (el) el.remove();
}

function scrollBottom() {
    const el = document.getElementById('chatbot-messages');
    setTimeout(() => { el.scrollTop = el.scrollHeight; }, 50);
}

function escHtml(t) {
    return t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>');
}
</script>
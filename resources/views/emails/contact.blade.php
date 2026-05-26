{{-- resources/views/emails/contact.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',Arial,sans-serif;background:#F0FDF4;color:#1A2E1A}
.wrap{max-width:600px;margin:0 auto;padding:28px 16px}
.card{background:white;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(22,101,52,.1)}
.hdr{background:linear-gradient(135deg,#166534,#16A34A);padding:28px 36px;text-align:center}
.hdr-logo{color:white;font-size:24px;font-weight:900;letter-spacing:-.5px}
.hdr-logo span{color:#FCD34D}
.hdr-sub{color:rgba(255,255,255,.75);font-size:12px;margin-top:4px;letter-spacing:1px}
.body{padding:32px 36px}
.badge{display:inline-block;background:#F0FDF4;color:#166534;border:1px solid #DCFCE7;
    border-radius:50px;font-size:12px;font-weight:700;padding:5px 14px;margin-bottom:18px}
h1{font-size:22px;font-weight:800;color:#166534;margin-bottom:8px}
p{font-size:14px;color:#374151;line-height:1.75;margin-bottom:10px}
.info-box{background:#F0FDF4;border:1px solid #DCFCE7;border-radius:12px;
    padding:18px 20px;margin:20px 0}
.row{display:flex;padding:8px 0;border-bottom:1px solid #DCFCE7;font-size:14px}
.row:last-child{border-bottom:none}
.lbl{color:#64748B;min-width:110px;font-weight:600}
.val{color:#052E16;font-weight:500;flex:1}
.msg-box{background:#FAFFFE;border:1px solid #DCFCE7;border-radius:12px;
    padding:18px 20px;margin:16px 0}
.msg-box p{color:#374151;font-size:14px;line-height:1.8;white-space:pre-wrap;margin:0}
.btn{display:inline-block;padding:12px 28px;
    background:linear-gradient(135deg,#166534,#16A34A);
    color:white;text-decoration:none;border-radius:10px;
    font-weight:700;font-size:14px;margin-top:8px}
.footer{background:#F0FDF4;padding:18px 36px;text-align:center;border-top:1px solid #DCFCE7}
.footer p{font-size:12px;color:#64748B;line-height:1.7}
.footer a{color:#166534;font-weight:600;text-decoration:none}
</style>
</head>
<body>
<div class="wrap">
    <div class="card">
        {{-- Header --}}
        <div class="hdr">
            <div class="hdr-logo">PORO<span>Z</span></div>
            <div class="hdr-sub">INSTITUT · PESAN KONTAK MASUK</div>
        </div>

        {{-- Body --}}
        <div class="body">
            <div class="badge">📨 Pesan Baru dari Website</div>
            <h1>Ada Pesan Masuk!</h1>
            <p>Seseorang mengirimkan pesan melalui formulir kontak website Poroz Institut.</p>

            {{-- Info Pengirim --}}
            <div class="info-box">
                <div class="row">
                    <span class="lbl">👤 Nama</span>
                    <span class="val">{{ $name }}</span>
                </div>
                <div class="row">
                    <span class="lbl">✉ Email</span>
                    <span class="val">{{ $email }}</span>
                </div>
                <div class="row">
                    <span class="lbl">📱 WhatsApp</span>
                    <span class="val">{{ $phone }}</span>
                </div>
                <div class="row">
                    <span class="lbl">📋 Topik</span>
                    <span class="val">{{ $topic }}</span>
                </div>
                <div class="row">
                    <span class="lbl">📝 Subjek</span>
                    <span class="val">{{ $subject }}</span>
                </div>
                <div class="row">
                    <span class="lbl">🕐 Waktu</span>
                    <span class="val">{{ now()->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>

            {{-- Isi Pesan --}}
            <p style="font-weight:700;color:#052E16;margin-bottom:8px">💬 Isi Pesan:</p>
            <div class="msg-box">
                <p>{{ $userMessage }}</p>
            </div>

            <p style="margin-top:16px;color:#64748B;font-size:13px">
                Untuk membalas, klik tombol di bawah atau reply langsung ke email pengirim.
            </p>

            <a href="mailto:{{ $email }}?subject=Re: {{ $subject }}"
               class="btn">
                ↩️ Balas ke {{ $name }}
            </a>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>
                Email ini dikirim otomatis dari form kontak
                <strong>Poroz Institut</strong>.<br>
                <a href="{{ url('/') }}">poroz.id</a> |
                <a href="https://wa.me/6281288334547">WhatsApp</a>
            </p>
            <p style="margin-top:6px">© {{ date('Y') }} Poroz Institut. All rights reserved.</p>
        </div>
    </div>
</div>
</body>
</html>
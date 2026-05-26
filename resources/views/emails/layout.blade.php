<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<style>
* { box-sizing:border-box; margin:0; padding:0; }
body { font-family:'Segoe UI',Arial,sans-serif; background:#F0FDF4; color:#1A2E1A; }
.wrapper { max-width:600px; margin:0 auto; padding:32px 16px; }
.card { background:white; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(22,101,52,.1); }
.header { background:linear-gradient(135deg,#166534,#16A34A); padding:32px 40px; text-align:center; }
.header-logo { color:white; font-size:26px; font-weight:900; letter-spacing:-0.5px; }
.header-logo span { color:#FCD34D; }
.header-tagline { color:rgba(255,255,255,.75); font-size:12px; margin-top:4px; letter-spacing:1px; }
.body { padding:36px 40px; }
.footer { background:#F0FDF4; padding:20px 40px; text-align:center; border-top:1px solid #DCFCE7; }
.footer p { font-size:12px; color:#64748B; line-height:1.7; }
.footer a { color:#166534; font-weight:600; }
.btn {
    display:inline-block; padding:14px 32px;
    background:linear-gradient(135deg,#166534,#16A34A);
    color:white; text-decoration:none; border-radius:12px;
    font-weight:700; font-size:15px;
    box-shadow:0 4px 16px rgba(22,163,74,.3);
}
.divider { height:1px; background:#DCFCE7; margin:24px 0; }
.info-box {
    background:#F0FDF4; border:1px solid #BBF7D0;
    border-radius:12px; padding:16px 20px; margin:20px 0;
}
.info-row { display:flex; justify-content:space-between; padding:8px 0;
            border-bottom:1px solid #DCFCE7; font-size:14px; }
.info-row:last-child { border-bottom:none; }
.info-label { color:#64748B; }
.info-value { font-weight:700; color:#166534; }
.warning-box {
    background:#FEF3C7; border:1px solid #FDE68A;
    border-radius:12px; padding:14px 18px; margin:16px 0;
}
.success-box {
    background:#DCFCE7; border:1px solid #86EFAC;
    border-radius:12px; padding:14px 18px; margin:16px 0;
}
.danger-box {
    background:#FEE2E2; border:1px solid #FECACA;
    border-radius:12px; padding:14px 18px; margin:16px 0;
}
h1 { font-size:24px; font-weight:800; color:#166534; margin-bottom:8px; }
h2 { font-size:18px; font-weight:700; color:#166534; margin-bottom:8px; }
p  { font-size:14px; color:#374151; line-height:1.8; margin-bottom:12px; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        {{-- Header --}}
        <div class="header">
            <div class="header-logo">PORO<span>Z</span></div>
            <div class="header-tagline">INSTITUT · PLATFORM PELATIHAN ONLINE</div>
        </div>

        {{-- Body --}}
        <div class="body">
            @yield('content')
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>
                Email ini dikirim otomatis oleh sistem <strong>Poroz Institut</strong>.<br>
                Jangan membalas email ini. Untuk bantuan hubungi
                <a href="mailto:porozsmo@gmail.com">porozsmo@gmail.com</a>
            </p>
            <p style="margin-top:8px">
                © {{ date('Y') }} Poroz Institut. All rights reserved.<br>
                <a href="{{ url('/') }}">poroz.id</a> |
                <a href="https://wa.me/6281288334547">WhatsApp</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
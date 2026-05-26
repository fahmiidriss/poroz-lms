<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tidak Ada Koneksi — Poroz Institut</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{
    font-family:'DM Sans',sans-serif;
    min-height:100vh;
    background:linear-gradient(135deg,#052E16,#166534);
    display:flex;align-items:center;justify-content:center;
    padding:24px;
}
.card{
    background:white;border-radius:24px;padding:48px 36px;
    max-width:420px;width:100%;text-align:center;
    box-shadow:0 20px 60px rgba(0,0,0,.25);
}
.icon{font-size:72px;margin-bottom:24px;display:block}
h1{font-family:'Syne',sans-serif;font-size:26px;font-weight:800;
   color:#052E16;margin-bottom:12px}
p{font-size:15px;color:#64748B;line-height:1.7;margin-bottom:28px}
.tips{background:#F0FDF4;border:1px solid #DCFCE7;border-radius:14px;
      padding:16px;margin-bottom:24px;text-align:left}
.tips p{font-size:13px;color:#166534;margin:0;line-height:1.7}
.btn{
    display:block;width:100%;padding:14px;
    background:linear-gradient(135deg,#166534,#16A34A);
    color:white;font-family:'DM Sans',sans-serif;
    font-size:15px;font-weight:700;border:none;
    border-radius:12px;cursor:pointer;transition:all .2s;
    box-shadow:0 4px 16px rgba(22,163,74,.3);margin-bottom:12px;
}
.btn:hover{background:linear-gradient(135deg,#14532D,#15803D)}
.btn-outline{
    display:block;width:100%;padding:12px;
    background:none;border:1.5px solid #DCFCE7;
    color:#166534;font-family:'DM Sans',sans-serif;
    font-size:15px;font-weight:600;border-radius:12px;cursor:pointer;
}
</style>
</head>
<body>
<div class="card">
    <span class="icon">📡</span>
    <h1>Tidak Ada Koneksi Internet</h1>
    <p>
        Sepertinya kamu sedang offline. Periksa koneksi internet
        kamu dan coba lagi.
    </p>
    <div class="tips">
        <p>
            💡 <strong>Tips:</strong><br>
            • Periksa WiFi atau data seluler kamu<br>
            • Coba aktifkan & matikan mode pesawat<br>
            • Restart koneksi internet kamu
        </p>
    </div>
    <button class="btn" onclick="window.location.reload()">
        🔄 Coba Lagi
    </button>
    <button class="btn-outline" onclick="window.history.back()">
        ← Kembali
    </button>
    <p style="font-size:12px;color:#94A3B8;margin-top:16px;margin-bottom:0">
        Poroz Institut — Platform Pelatihan Online Islami
    </p>
</div>
</body>
</html>
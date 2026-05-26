{{-- resources/views/certificate/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'DejaVu Sans',sans-serif; background:white; padding:30px; }
.outer { border:6px solid #2563EB; border-radius:12px; padding:30px; position:relative; }
.inner { border:2px solid #BFDBFE; border-radius:10px; padding:30px; text-align:center; }
.watermark {
    position:absolute; top:50%; left:50%; transform:translate(-50%,-50%) rotate(-30deg);
    font-size:100px; font-weight:900; color:rgba(37,99,235,0.05);
    white-space:nowrap; pointer-events:none; z-index:0;
}
.content { position:relative; z-index:1; }
.logo { font-size:22px; font-weight:900; color:#2563EB; margin-bottom:16px; }
.logo span { background:#2563EB; color:white; padding:2px 8px; border-radius:4px; font-size:14px; }
.divider { display:flex; align-items:center; gap:12px; margin:14px 0; }
.divider-line { flex:1; height:1px; background:linear-gradient(90deg,transparent,#BFDBFE,transparent); }
.heading { font-size:11px; letter-spacing:3px; text-transform:uppercase; color:#94A3B8; margin-bottom:4px; }
.title { font-size:28px; font-weight:900; color:#0F172A; margin-bottom:16px; }
.given { font-size:13px; color:#64748B; margin-bottom:8px; }
.name { font-size:36px; font-weight:900; color:#1D4ED8; border-bottom:2px solid #BFDBFE; padding-bottom:12px; margin-bottom:12px; }
.desc { font-size:13px; color:#475569; line-height:1.6; margin-bottom:16px; }
.course-box { display:inline-block; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; padding:10px 24px; font-size:18px; font-weight:700; color:#1E3A8A; margin-bottom:20px; }
.info-row { display:flex; justify-content:center; gap:40px; margin-bottom:24px; }
.info-item { text-align:center; }
.info-label { font-size:9px; font-weight:700; color:#94A3B8; text-transform:uppercase; letter-spacing:2px; margin-bottom:4px; }
.info-value { font-size:13px; font-weight:600; color:#334155; }
.footer { display:flex; justify-content:space-between; align-items:flex-end; padding-top:20px; border-top:1px solid #E2E8F0; }
.sign { text-align:center; }
.sign-name-cursive { font-size:18px; color:#94A3B8; font-style:italic; margin-bottom:6px; }
.sign-line { width:140px; height:1px; background:#CBD5E1; margin:0 auto 6px; }
.sign-name { font-size:12px; font-weight:700; color:#0F172A; }
.sign-title { font-size:10px; color:#94A3B8; }
.seal { width:64px; height:64px; border-radius:50%; border:3px solid #2563EB; display:flex; flex-direction:column; align-items:center; justify-content:center; font-size:22px; }
.cert-id { font-size:10px; color:#94A3B8; font-family:monospace; margin-top:14px; text-align:center; }
</style>
</head>
<body>
<div class="outer">
    <div class="watermark">Poroz Institut</div>
    <div class="inner">
        <div class="content">
            <div class="logo"><span>Poroz</span>Institut Indonesia</div>
            <div class="divider">
                <div class="divider-line"></div>
                <span style="color:#F59E0B;font-size:14px">✦ ✦ ✦</span>
                <div class="divider-line"></div>
            </div>
            <div class="heading">Sertifikat Penyelesaian</div>
            <div class="title">Certificate of Completion</div>
            <div class="divider">
                <div class="divider-line"></div>
                <span style="color:#F59E0B">✦</span>
                <div class="divider-line"></div>
            </div>
            <div class="given">Dengan bangga diberikan kepada</div>
            <div class="name">{{ $certificate->user->name }}</div>
            <div class="desc">
                Telah menyelesaikan program pelatihan dan dinyatakan <strong>LULUS</strong><br>
                dengan nilai <strong style="color:#16A34A">{{ $certificate->score }}%</strong>
            </div>
            <div class="course-box">{{ $certificate->course->title }}</div>
            <div class="info-row">
                <div class="info-item">
                    <div class="info-label">Tanggal Lulus</div>
                    <div class="info-value">{{ $certificate->issued_at->format('d F Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Durasi</div>
                    <div class="info-value">{{ $certificate->course->duration }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Nilai Ujian</div>
                    <div class="info-value" style="color:#16A34A">{{ $certificate->score }}%</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Instruktur</div>
                    <div class="info-value">{{ $certificate->course->instructor_name }}</div>
                </div>
            </div>
            <div class="footer">
                <div class="sign">
                    <div class="sign-name-cursive">Dr. Ahmad Fauzi</div>
                    <div class="sign-line"></div>
                    <div class="sign-name">Dr. Ahmad Fauzi, Ph.D</div>
                    <div class="sign-title">CEO & Founder, Poroz Institut</div>
                </div>
                <div class="seal">
                    <div>🏆</div>
                    <div style="font-size:8px;font-weight:700;color:#2563EB">Poroz Institut</div>
                </div>
                <div class="sign">
                    <div class="sign-name-cursive">{{ $certificate->course->instructor_name }}</div>
                    <div class="sign-line"></div>
                    <div class="sign-name">{{ $certificate->course->instructor_name }}</div>
                    <div class="sign-title">Instruktur, {{ $certificate->course->category }}</div>
                </div>
            </div>
            <div class="cert-id">
                No. Sertifikat: {{ $certificate->certificate_number }} |
                Verifikasi: {{ url('/verify/' . $certificate->certificate_number) }}
            </div>
        </div>
    </div>
</div>
</body>
</html>
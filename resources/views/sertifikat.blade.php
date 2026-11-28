<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Kelulusan – PyQuest</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 landscape; margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', sans-serif; background: #eef4ff; color: #1e293b; display: flex; flex-direction: column; align-items: center; padding: 28px 20px; }
        .pq-cert-toolbar { display: flex; gap: 12px; margin-bottom: 20px; }
        .pq-cert-btn { background: #2563eb; color: #ffffff; border: none; border-radius: 10px; padding: 11px 22px; font-weight: 800; font-size: 0.9rem; cursor: pointer; text-decoration: none; }
        .pq-cert-btn.is-outline { background: #ffffff; color: #1e293b; border: 1px solid #cbd5e1; }
        .pq-cert-sheet { width: 1040px; max-width: 100%; background: #ffffff; border: 14px solid #1d4ed8; outline: 4px solid #f59e0b; outline-offset: -22px; padding: 52px 64px; text-align: center; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.14); position: relative; }
        .pq-cert-logo { height: 74px; margin-bottom: 10px; }
        .pq-cert-kicker { display: block; font-size: 0.85rem; font-weight: 800; letter-spacing: 0.18em; color: #2563eb; margin-bottom: 8px; }
        .pq-cert-title { margin: 0 0 18px; font-size: 2.35rem; font-weight: 800; color: #0f172a; }
        .pq-cert-sub { margin: 0; font-size: 1rem; color: #475569; }
        .pq-cert-name { margin: 14px 0; font-size: 2.2rem; font-weight: 800; color: #1d4ed8; border-bottom: 3px solid #dbeafe; display: inline-block; padding: 0 28px 8px; }
        .pq-cert-desc { margin: 10px auto 26px; max-width: 680px; font-size: 1.02rem; line-height: 1.6; color: #334155; }
        .pq-cert-meta { display: flex; justify-content: center; gap: 40px; margin-bottom: 34px; }
        .pq-cert-meta div { background: #f4f8ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 12px 24px; }
        .pq-cert-meta small { display: block; font-size: 0.72rem; font-weight: 800; color: #64748b; }
        .pq-cert-meta strong { font-size: 1.15rem; color: #1e293b; }
        .pq-cert-footer { display: flex; justify-content: space-between; align-items: flex-end; padding-top: 22px; border-top: 1px solid #e2e8f0; font-size: 0.86rem; color: #475569; }
        @media print {
            body { background: #ffffff; padding: 0; }
            .pq-cert-toolbar { display: none; }
            .pq-cert-sheet { width: 100%; height: 100vh; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="pq-cert-toolbar">
        <button type="button" class="pq-cert-btn" onclick="window.print()">Download / Simpan PDF</button>
        <a href="{{ route('belajar') }}" class="pq-cert-btn is-outline">Kembali ke Daftar Materi</a>
    </div>

    <div class="pq-cert-sheet">
        <img src="{{ asset('images/LogoPyQuest.png') }}" alt="PyQuest" class="pq-cert-logo">
        <span class="pq-cert-kicker">PLATFORM EDUKASI ALGORITMA PYTHON</span>
        <h1 class="pq-cert-title">SERTIFIKAT KELULUSAN</h1>
        <p class="pq-cert-sub">Diberikan dengan bangga kepada:</p>
        <div class="pq-cert-name">{{ $user->name }}</div>
        <p class="pq-cert-desc">
            Telah berhasil menyelesaikan <strong>{{ $sub['title'] }}</strong> pada modul
            <strong>{{ $module['title'] }}</strong> dengan penuh dedikasi dan pemahaman algoritma Python yang baik.
        </p>

        <div class="pq-cert-meta">
            <div>
                <small>SKOR AKHIR</small>
                <strong>{{ $score }} / 100</strong>
            </div>
            <div>
                <small>STATUS KELULUSAN</small>
                <strong>LULUS</strong>
            </div>
            <div>
                <small>TANGGAL</small>
                <strong>{{ now()->format('d F Y') }}</strong>
            </div>
        </div>

        <div class="pq-cert-footer">
            <span>© 2026 PyQuest : Platform Edukasi Algoritma Python</span>
            <strong>Tim Pengembang PyQuest</strong>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pratinjau Dokumen - {{ $chapter->chapter_name }}</title>
  <link rel="icon" type="image/jpeg" href="/images/sibimbingan-logo.jpg" />
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 20px 16px 40px;
      background: #eef1f7;
      color: #111827;
      font-family: "Times New Roman", Georgia, serif;
      font-size: 11.5pt;
      line-height: 1.65;
    }
    .toolbar {
      width: min(210mm, 100%);
      margin: 0 auto 14px;
      padding: 10px 14px;
      border-radius: 12px;
      background: #ffffff;
      box-shadow: 0 4px 16px rgba(17, 24, 39, 0.06);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      font-family: "Segoe UI", Arial, sans-serif;
      font-size: 13px;
    }
    .btn {
      padding: 7px 13px;
      border-radius: 8px;
      border: 1px solid #d7dce8;
      background: #ffffff;
      color: #111827;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
    }
    .btn-primary {
      background: #4556f5;
      border-color: #4556f5;
      color: #ffffff;
    }
    .paper {
      width: min(210mm, 100%);
      min-height: 260mm;
      margin: 0 auto;
      padding: 22mm 24mm;
      background: #ffffff;
      border-radius: 8px;
      box-shadow: 0 12px 36px rgba(17, 24, 39, 0.08);
    }
    .doc-meta {
      font-family: "Segoe UI", Arial, sans-serif;
      font-size: 12px;
      color: #475569;
      padding-bottom: 12px;
      margin-bottom: 20px;
      border-bottom: 1.5px solid #cbd5e1;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 8px;
    }
    h1 {
      margin: 0 0 6px;
      font-size: 15pt;
      text-align: center;
      text-transform: uppercase;
    }
    .subtitle {
      text-align: center;
      margin: 0 0 22px;
      font-size: 11.5pt;
      color: #334155;
    }
    h2 { font-size: 12.5pt; margin: 18px 0 8px; }
    p { text-align: justify; margin: 0 0 12px; }
    .rev-box {
      margin-top: 24px;
      padding: 12px 14px;
      border-radius: 8px;
      background: #fffbeb;
      border: 1px solid #fde68a;
      font-family: "Segoe UI", Arial, sans-serif;
      font-size: 12.5px;
      color: #92400e;
    }
    @media print {
      body { background: #ffffff; padding: 0; }
      .toolbar { display: none; }
      .paper { box-shadow: none; border-radius: 0; padding: 18mm 20mm; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="{{ route('dashboard') }}" class="btn">&larr; Kembali ke Dashboard</a>
    <div style="display:flex; gap:8px; align-items:center;">
      <span style="color:#64748b;">Pratinjau Naskah Demo · {{ $chapter->chapter_code }}</span>
      <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Save PDF</button>
    </div>
  </div>

  <article class="paper">
    <div class="doc-meta">
      <span><strong>{{ $chapter->thesis->student->name }}</strong> (NPM: {{ $chapter->thesis->student->nim_nidn }})</span>
      <span>Status: <strong>{{ strtoupper($chapter->status) }}</strong> · Pembimbing: {{ $chapter->thesis->supervisor->name }}</span>
    </div>

    <h1>{{ $chapter->chapter_name }}</h1>
    <p class="subtitle">{{ $chapter->thesis->title }}</p>

    <h2>1. Ringkasan Naskah</h2>
    <p>
      Dokumen ini merupakan pratinjau naskah demo pada portal <strong>SiBimbingan</strong> untuk tahap <strong>{{ $chapter->chapter_name }}</strong>. Pada implementasi nyata, mahasiswa dapat melampirkan tautan dokumen Google Docs/Drive atau unggahan PDF yang langsung ditinjau oleh dosen pembimbing.
    </p>

    @if ($chapter->student_note)
      <h2>2. Catatan Pengajuan Mahasiswa</h2>
      <p>{{ $chapter->student_note }}</p>
    @endif

    <h2>{{ $chapter->student_note ? '3' : '2' }}. Ruang Lingkup &amp; Fokus Pembahasan</h2>
    <p>
      Penyusunan bagian ini mencakup pemetaan kebutuhan aktor (Mahasiswa, Dosen Pembimbing, Admin Program Studi), perancangan basis data relasional 6 entitas ternormalisasi (3NF), validasi alur persetujuan bab, serta integrasi REST API JSON terautentikasi Bearer Token.
    </p>

    @if ($chapter->revisions->count())
      <div class="rev-box">
        <strong>Riwayat Catatan Revisi Dosen:</strong>
        @foreach ($chapter->revisions as $rev)
          <div style="margin-top:6px;">
            [{{ $rev->version_label }} · {{ strtoupper($rev->status) }}] {{ $rev->notes }} ({{ $rev->author->name }})
          </div>
        @endforeach
      </div>
    @endif
  </article>
</body>
</html>

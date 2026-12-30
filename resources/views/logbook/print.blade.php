<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kartu Kendali Bimbingan - {{ $thesis->student->name }}</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 20px;
      background: #e2e8f0;
      color: #0f172a;
      font-family: "Calibri", Arial, sans-serif;
      font-size: 10.5pt;
    }
    .toolbar {
      width: 210mm;
      margin: 0 auto 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .btn {
      padding: 8px 14px;
      border-radius: 6px;
      border: 0;
      background: #0b1f3a;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      font-size: 13px;
    }
    .sheet {
      width: 210mm;
      min-height: 297mm;
      margin: 0 auto;
      padding: 16mm;
      background: #ffffff;
      box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    .kop {
      text-align: center;
      border-bottom: 2px solid #0f172a;
      padding-bottom: 10px;
      margin-bottom: 14px;
    }
    .kop h1 { margin: 0; font-size: 14pt; text-transform: uppercase; }
    .kop p { margin: 3px 0 0; font-size: 10pt; color: #334155; }
    .meta { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
    .meta td { padding: 3px 4px; vertical-align: top; }
    table.log { width: 100%; border-collapse: collapse; margin-top: 8px; }
    table.log th, table.log td { border: 1px solid #334155; padding: 6px 8px; text-align: left; vertical-align: top; font-size: 9.5pt; }
    table.log th { background: #f1f5f9; }
    .ttd {
      margin-top: 28px;
      display: flex;
      justify-content: space-between;
      font-size: 10pt;
    }
    @page { size: A4 portrait; margin: 0; }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none; }
      .sheet { box-shadow: none; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="{{ route('dashboard') }}" class="btn">&larr; Kembali ke Dashboard</a>
    <button type="button" class="btn" onclick="window.print()">Cetak / Save PDF (A4)</button>
  </div>

  <article class="sheet">
    <header class="kop">
      <h1>Kartu Kendali Bimbingan Skripsi</h1>
      <p>Program Studi S1 Sistem Informasi · Universitas Indo Global Mandiri Palembang</p>
    </header>

    <table class="meta">
      <tr><td style="width:150px;"><strong>Nama Mahasiswa</strong></td><td>: {{ $thesis->student->name }}</td></tr>
      <tr><td><strong>NIM</strong></td><td>: {{ $thesis->student->nim_nidn }}</td></tr>
      <tr><td><strong>Judul Skripsi</strong></td><td>: {{ $thesis->title }}</td></tr>
      <tr><td><strong>Dosen Pembimbing</strong></td><td>: {{ $thesis->supervisor->name }} (NIDN: {{ $thesis->supervisor->nim_nidn }})</td></tr>
      <tr><td><strong>Progres Bab</strong></td><td>: {{ $thesis->progress_percent }}% ({{ $thesis->chapters->where('status', 'disetujui')->count() }}/{{ $thesis->chapters->count() }} Bab Disetujui)</td></tr>
    </table>

    <table class="log">
      <thead>
        <tr>
          <th style="width:36px;">No</th>
          <th style="width:88px;">Tanggal</th>
          <th style="width:90px;">Bab</th>
          <th>Ringkasan Bimbingan &amp; Tindak Lanjut</th>
          <th style="width:96px;">Status Paraf</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($thesis->logs->sortBy('session_number') as $log)
          <tr>
            <td>{{ $log->session_number }}</td>
            <td>{{ $log->meeting_date->format('d/m/Y') }}</td>
            <td>{{ $log->chapter->chapter_code ?? '-' }}</td>
            <td>
              {{ $log->discussion_summary }}
              @if ($log->action_items)
                <br /><em>Tindak lanjut: {{ $log->action_items }}</em>
              @endif
            </td>
            <td>{{ $log->verified_by_lecturer ? 'TERVERIFIKASI' : 'MENUNGGU' }}</td>
          </tr>
        @empty
          <tr><td colspan="5">Belum ada catatan logbook bimbingan.</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="ttd">
      <div>
        <p>Mahasiswa,</p>
        <div style="height:56px;"></div>
        <p><strong>{{ $thesis->student->name }}</strong><br />NIM. {{ $thesis->student->nim_nidn }}</p>
      </div>
      <div>
        <p>Palembang, {{ now()->format('d M Y') }}<br />Dosen Pembimbing,</p>
        <div style="height:40px;"></div>
        <p><strong>{{ $thesis->supervisor->name }}</strong><br />NIDN. {{ $thesis->supervisor->nim_nidn }}</p>
      </div>
    </div>
  </article>
</body>
</html>

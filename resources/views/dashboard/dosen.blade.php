@extends('layouts.app')

@section('title', 'Dashboard Dosen Pembimbing')
@section('page-title', 'Panel Dosen Pembimbing')

@section('sidebar-cta')
  @if ($theses->first())
    <a href="{{ route('logbook.print', $theses->first()) }}" target="_blank" class="dd-spot-btn">Lihat Kartu Kendali</a>
  @endif
@endsection

@section('content')
<div class="dd-kpi-grid dd-kpi-grid--4">
  <div class="dd-kpi dd-kpi--hero">
    <div class="dd-kpi-label">Mahasiswa Bimbingan</div>
    <div class="dd-kpi-val" data-count-to="{{ $theses->count() }}">{{ $theses->count() }}</div>
  </div>
  <div class="dd-kpi">
    <div class="dd-kpi-label">Jadwal Menunggu</div>
    <div class="dd-kpi-val" data-count-to="{{ $pendingSchedules->count() }}">{{ $pendingSchedules->count() }}</div>
  </div>
  <div class="dd-kpi">
    <div class="dd-kpi-label">Logbook Belum Paraf</div>
    <div class="dd-kpi-val" data-count-to="{{ $unverifiedLogs->count() }}">{{ $unverifiedLogs->count() }}</div>
  </div>
  <div class="dd-kpi">
    <div class="dd-kpi-label">Rata-rata Progres</div>
    @php $avgDosen = $theses->count() ? (int) round($theses->avg('progress_percent')) : 0; @endphp
    <div class="dd-kpi-val" data-count-to="{{ $avgDosen }}" data-count-suffix="%">{{ $avgDosen }}%</div>
  </div>
</div>

<section class="dd-card">
  <div class="dd-card-head">
    <div>
      <h2 class="dd-card-title">Antrean Review &amp; Persetujuan</h2>
      <p class="dd-card-sub">Pilih tab untuk meninjau bab, jadwal, atau paraf logbook mahasiswa</p>
    </div>
    <div class="dd-tabs" role="tablist">
      <button type="button" class="dd-tab is-active" data-tab-trigger="reviews">Review Bab</button>
      <button type="button" class="dd-tab" data-tab-trigger="schedules">Jadwal ({{ $pendingSchedules->count() }})</button>
      <button type="button" class="dd-tab" data-tab-trigger="logs">Logbook ({{ $unverifiedLogs->count() }})</button>
    </div>
  </div>

  <div class="tab-panel is-active" data-tab-panel="reviews">
    @foreach ($theses as $thesis)
      <div class="dd-row">
        <div class="dd-row-top" style="margin-bottom:8px;">
          <div>
            <strong>{{ $thesis->student->name }}</strong>
            <span class="mono">({{ $thesis->student->nim_nidn }}) · {{ $thesis->progress_percent }}%</span>
            <div style="font-size:12.5px; color:var(--muted);">{{ $thesis->title }}</div>
          </div>
          <a href="{{ route('logbook.print', $thesis) }}" target="_blank" class="btn btn-xs">Kartu Kendali</a>
        </div>
        @foreach ($thesis->chapters->whereIn('status', ['diajukan', 'revisi']) as $ch)
          <div style="padding:10px 12px; border-radius:11px; background:#ffffff; border:1px solid var(--border); margin-top:8px;">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
              <span><strong>{{ $ch->chapter_name }}</strong> <span class="dd-pill pill-warn" style="margin-left:6px;">{{ $ch->status }}</span></span>
              @if ($ch->document_url)
                <a href="{{ $ch->document_url }}" target="_blank" class="btn btn-xs">Cek File &nearr;</a>
              @endif
            </div>
            <form method="POST" action="{{ route('chapters.review', $ch) }}" style="margin-top:8px; display:flex; flex-wrap:wrap; gap:6px;">
              @csrf
              <input type="text" name="notes" class="input" style="flex:1; min-width:200px;" placeholder="Catatan revisi (isi jika minta revisi)" />
              <button type="submit" name="decision" value="disetujui" class="btn btn-ok btn-xs">ACC Bab</button>
              <button type="submit" name="decision" value="revisi" class="btn btn-warn btn-xs">Minta Revisi</button>
            </form>
          </div>
        @endforeach
      </div>
    @endforeach
  </div>

  <div class="tab-panel" data-tab-panel="schedules">
    @forelse ($pendingSchedules as $sched)
      <div class="dd-row">
        <strong>{{ $sched->student->name }}</strong> · {{ $sched->scheduled_at->format('d M Y, H:i') }} WIB ({{ strtoupper($sched->mode) }})
        <div style="font-size:12.5px; color:var(--muted); margin:3px 0 8px;">{{ $sched->agenda }}</div>
        <form method="POST" action="{{ route('schedules.status', $sched) }}" style="display:flex; flex-wrap:wrap; gap:6px;">
          @csrf
          <input type="text" name="lecturer_note" class="input" style="flex:1; min-width:180px;" placeholder="Catatan singkat (opsional)" />
          <button type="submit" name="status" value="disetujui" class="btn btn-ok btn-xs">Setujui</button>
          <button type="submit" name="status" value="ditolak" class="btn btn-warn btn-xs">Tolak</button>
        </form>
      </div>
    @empty
      <p class="dd-card-sub">Tidak ada jadwal yang menunggu persetujuan.</p>
    @endforelse
  </div>

  <div class="tab-panel" data-tab-panel="logs">
    @forelse ($unverifiedLogs as $log)
      <div class="dd-row">
        <div class="dd-row-top">
          <div>
            <strong>{{ $log->thesis->student->name }} · Sesi #{{ $log->session_number }}</strong>
            <div style="font-size:13px; color:var(--ink-2); margin-top:2px;">{{ $log->discussion_summary }}</div>
          </div>
          <form method="POST" action="{{ route('logs.verify', $log) }}">
            @csrf
            <button type="submit" class="btn btn-ok btn-xs">Paraf Digital</button>
          </form>
        </div>
      </div>
    @empty
      <p class="dd-card-sub">Semua logbook mahasiswa sudah terverifikasi.</p>
    @endforelse
  </div>
</section>
@endsection

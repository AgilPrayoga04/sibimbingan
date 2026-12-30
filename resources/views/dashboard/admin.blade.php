@extends('layouts.app')

@section('title', 'Dashboard Admin Prodi')
@section('page-title', 'Monitoring Skripsi Prodi')

@section('sidebar-cta')
  @if ($theses->first())
    <a href="{{ route('logbook.print', $theses->first()) }}" target="_blank" class="dd-spot-btn">Cetak Rekap A4</a>
  @endif
@endsection

@section('header-actions')
  @if ($unassignedStudents->count())
    <button type="button" class="dd-icon-btn" data-open-drawer="drawerNewThesis">+ Plotting Skripsi</button>
  @endif
@endsection

@section('content')
<div class="dd-kpi-grid dd-kpi-grid--4">
  <div class="dd-kpi dd-kpi--hero">
    <div class="dd-kpi-label">Total Skripsi Aktif</div>
    <div class="dd-kpi-val" data-count-to="{{ $stats['total_theses'] }}">{{ $stats['total_theses'] }}</div>
  </div>
  <div class="dd-kpi">
    <div class="dd-kpi-label">Rata-rata Progres</div>
    <div class="dd-kpi-val" data-count-to="{{ $stats['avg_progress'] }}" data-count-suffix="%">{{ $stats['avg_progress'] }}%</div>
  </div>
  <div class="dd-kpi">
    <div class="dd-kpi-label">Logbook Terverifikasi</div>
    <div class="dd-kpi-val" data-count-to="{{ $stats['verified_logs'] }}">{{ $stats['verified_logs'] }}</div>
  </div>
  <div class="dd-kpi">
    <div class="dd-kpi-label">Siap Sidang</div>
    <div class="dd-kpi-val" data-count-to="{{ $stats['ready_defense'] }}">{{ $stats['ready_defense'] }}</div>
  </div>
</div>

<section class="dd-card">
  <div class="dd-card-head">
    <div>
      <h2 class="dd-card-title">Daftar Mahasiswa Skripsi S1 Sistem Informasi</h2>
      <p class="dd-card-sub">Monitoring progres kelulusan bab dan verifikasi logbook pembimbing</p>
    </div>
    <span class="dd-pill pill-blue">{{ $theses->count() }} Aktif</span>
  </div>

  <table class="dd-table">
    <thead>
      <tr>
        <th>Mahasiswa</th>
        <th>Judul Skripsi</th>
        <th>Pembimbing</th>
        <th>Status</th>
        <th>Progres</th>
        <th>Logbook</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @foreach ($theses as $thesis)
        <tr>
          <td>
            <strong>{{ $thesis->student->name }}</strong><br />
            <span class="mono">{{ $thesis->student->nim_nidn }}</span>
          </td>
          <td>{{ $thesis->title }}</td>
          <td>{{ $thesis->supervisor->name }}</td>
          <td><span class="dd-pill pill-blue">{{ str_replace('_', ' ', $thesis->status) }}</span></td>
          <td class="tnum"><strong>{{ $thesis->progress_percent }}%</strong></td>
          <td class="mono">{{ $thesis->logs->where('verified_by_lecturer', true)->count() }}/{{ $thesis->logs->count() }} ACC</td>
          <td style="text-align:right;">
            <a href="{{ route('logbook.print', $thesis) }}" target="_blank" class="btn btn-xs">Cetak PDF</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</section>

<!-- Drawer Tambah Plotting Skripsi Baru (Admin CRUD) -->
<div class="drawer-backdrop" id="drawerNewThesis" aria-hidden="true">
  <div class="drawer-panel" role="dialog" aria-modal="true">
    <div class="drawer-head">
      <h3>Tambah Plotting Skripsi</h3>
      <button type="button" class="btn btn-xs" data-close-drawer>Tutup</button>
    </div>
    <form method="POST" action="{{ route('theses.store') }}">
      @csrf
      <div class="field">
        <label for="student_id">Mahasiswa</label>
        <select id="student_id" name="student_id" required class="input">
          @foreach ($unassignedStudents as $stu)
            <option value="{{ $stu->id }}">{{ $stu->name }} ({{ $stu->nim_nidn }})</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="supervisor_id">Dosen Pembimbing</label>
        <select id="supervisor_id" name="supervisor_id" required class="input">
          @foreach ($lecturers as $lec)
            <option value="{{ $lec->id }}">{{ $lec->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="title">Judul Skripsi</label>
        <textarea id="title" name="title" rows="3" required class="input" placeholder="Masukkan judul skripsi mahasiswa"></textarea>
      </div>
      <div class="field">
        <label for="topic_area">Bidang Topik</label>
        <input id="topic_area" type="text" name="topic_area" required value="Rekayasa Sistem Informasi" class="input" />
      </div>
      <div class="field">
        <label for="academic_year">Tahun Akademik</label>
        <input id="academic_year" type="text" name="academic_year" required value="2026/2027" class="input" />
      </div>
      <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:16px;">
        <button type="button" class="btn" data-close-drawer>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Plotting</button>
      </div>
    </form>
  </div>
</div>
@endsection

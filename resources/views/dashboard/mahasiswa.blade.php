@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page-title', 'Ringkasan Skripsi')

@section('sidebar-cta')
  @if ($thesis)
    <a href="{{ route('logbook.print', $thesis) }}" target="_blank" class="dd-spot-btn">Cetak Kartu Kendali</a>
  @endif
@endsection

@section('header-actions')
  @if ($thesis)
    <button type="button" class="dd-icon-btn" data-open-drawer="drawerSchedule">+ Jadwal</button>
    <button type="button" class="dd-icon-btn" data-open-drawer="drawerLog">+ Logbook</button>
  @endif
@endsection

@section('content')
@if (! $thesis)
  <div class="dd-card">
    <h3 class="dd-card-title">Belum Ada Plotting Skripsi</h3>
    <p class="dd-card-sub">Hubungi Admin Program Studi untuk penetapan dosen pembimbing dan judul skripsi Anda.</p>
  </div>
@else
  @php
    $approvedCount = $thesis->chapters->where('status', 'disetujui')->count();
    $inProgressCount = $thesis->chapters->whereIn('status', ['diajukan', 'revisi'])->count();
    $pendingCount = $thesis->chapters->where('status', 'belum')->count();
    $totalChapters = $thesis->chapters->count();
    $openRevisions = $thesis->chapters->flatMap->revisions->where('status', 'open')->count();
    $verifiedLogs = $thesis->logs->where('verified_by_lecturer', true)->count();
    $totalLogs = $thesis->logs->count();
    $nextSchedule = $thesis->schedules->whereIn('status', ['menunggu', 'disetujui'])->sortBy('scheduled_at')->first();

    $c1 = 2 * pi() * 52;
    $c2 = 2 * pi() * 40;
    $c3 = 2 * pi() * 28;
    $off1 = $c1 * (1 - ($thesis->progress_percent / 100));
    $logPct = $totalLogs > 0 ? ($verifiedLogs / $totalLogs) : 0;
    $off2 = $c2 * (1 - $logPct);
    $actPct = $totalChapters > 0 ? (($approvedCount + $inProgressCount) / $totalChapters) : 0;
    $off3 = $c3 * (1 - $actPct);
  @endphp

  <!-- VIEW 1: DASHBOARD OVERVIEW (Bento Grid) -->
  <div class="tab-panel is-active" data-view-panel="overview">
  <div class="dd-bento">
    <!-- LEFT MAIN COLUMN -->
    <div class="dd-col">
      <!-- 2x2 Bento Stat Grid (Hero Blue Card + 3 White Cards) -->
      <div class="dd-kpi-grid">
        <div class="dd-kpi dd-kpi--hero">
          <div class="dd-kpi-top">
            <span class="dd-kpi-icon">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </span>
            <span class="dd-pill pill-green">{{ $approvedCount }}/{{ $totalChapters }} ACC</span>
          </div>
          <div>
            <div class="dd-kpi-label">Progres Kelulusan Bab</div>
            <div class="dd-kpi-bottom">
              <span class="dd-kpi-val" data-count-to="{{ $thesis->progress_percent }}" data-count-suffix="%">{{ $thesis->progress_percent }}%</span>
              <span class="dd-kpi-meta">Status: {{ str_replace('_', ' ', $thesis->status) }}</span>
            </div>
          </div>
        </div>

        <div class="dd-kpi">
          <div class="dd-kpi-top">
            <span class="dd-kpi-icon">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
            </span>
            <span class="dd-pill pill-ok">{{ $verifiedLogs }} Paraf</span>
          </div>
          <div>
            <div class="dd-kpi-label">Logbook Bimbingan</div>
            <div class="dd-kpi-bottom">
              <span class="dd-kpi-val" data-count-to="{{ $totalLogs }}">{{ $totalLogs }}</span>
              <span class="dd-kpi-meta">Total sesi tercatat</span>
            </div>
          </div>
        </div>

        <div class="dd-kpi">
          <div class="dd-kpi-top">
            <span class="dd-kpi-icon">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </span>
            <span class="dd-pill {{ $openRevisions ? 'pill-err' : 'pill-ok' }}">{{ $openRevisions ? 'Perlu Revisi' : 'Aman' }}</span>
          </div>
          <div>
            <div class="dd-kpi-label">Catatan Revisi Aktif</div>
            <div class="dd-kpi-bottom">
              <span class="dd-kpi-val" data-count-to="{{ $openRevisions }}">{{ $openRevisions }}</span>
              <span class="dd-kpi-meta">Dari dosen pembimbing</span>
            </div>
          </div>
        </div>

        <div class="dd-kpi">
          <div class="dd-kpi-top">
            <span class="dd-kpi-icon">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </span>
            <span class="dd-pill pill-blue">{{ $nextSchedule ? $nextSchedule->mode : 'Kosong' }}</span>
          </div>
          <div>
            <div class="dd-kpi-label">Jadwal Terdekat</div>
            <div class="dd-kpi-bottom">
              <span class="dd-kpi-val" style="font-size:21px;">{{ $nextSchedule ? $nextSchedule->scheduled_at->format('d M') : '-' }}</span>
              <span class="dd-kpi-meta">{{ $nextSchedule ? $nextSchedule->scheduled_at->format('H:i') . ' WIB' : 'Belum diajukan' }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Tabbed Workspace Bento Card -->
      <section class="dd-card">
        <div class="dd-card-head">
          <div>
            <h2 class="dd-card-title">{{ $thesis->title }}</h2>
            <p class="dd-card-sub">Pembimbing: <strong>{{ $thesis->supervisor->name }}</strong> · TA {{ $thesis->academic_year }}</p>
          </div>
          <div class="dd-tabs" role="tablist">
            <button type="button" class="dd-tab is-active" data-tab-trigger="chapters">Bab ({{ $totalChapters }})</button>
            <button type="button" class="dd-tab" data-tab-trigger="schedules">Jadwal ({{ $thesis->schedules->count() }})</button>
            <button type="button" class="dd-tab" data-tab-trigger="logbook">Logbook ({{ $totalLogs }})</button>
          </div>
        </div>

        <!-- TAB 1: Chapters -->
        <div class="tab-panel is-active" data-tab-panel="chapters">
          @foreach ($thesis->chapters as $chapter)
            <div class="dd-row">
              <div class="dd-row-top">
                <div class="dd-row-left">
                  <span class="mono" style="width:66px; flex-shrink:0;">{{ $chapter->chapter_code }}</span>
                  <strong style="font-size:13.5px; color:var(--ink);">{{ $chapter->chapter_name }}</strong>
                </div>
                <div class="dd-row-right">
                  <span class="dd-pill {{ $chapter->status === 'disetujui' ? 'pill-ok' : ($chapter->status === 'revisi' ? 'pill-warn' : ($chapter->status === 'diajukan' ? 'pill-blue' : 'pill-muted')) }}">
                    {{ $chapter->status }}
                  </span>
                  @if ($chapter->document_url)
                    <a href="{{ $chapter->document_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs">File &nearr;</a>
                  @endif
                  @if ($chapter->status !== 'disetujui')
                    <button
                      type="button"
                      class="btn btn-primary btn-xs"
                      data-open-drawer="drawerChapter"
                      data-chapter-action="{{ route('chapters.submit', $chapter) }}"
                      data-chapter-name="{{ $chapter->chapter_name }}"
                      data-chapter-url="{{ $chapter->document_url }}"
                      data-chapter-note="{{ $chapter->student_note }}"
                    >
                      {{ $chapter->status === 'belum' ? 'Ajukan' : 'Perbarui' }}
                    </button>
                  @endif
                </div>
              </div>
              @foreach ($chapter->revisions as $rev)
                <div class="dd-rev {{ $rev->status === 'resolved' ? 'is-resolved' : '' }}">
                  <strong>[{{ $rev->version_label }} · {{ strtoupper($rev->status) }}]</strong>
                  {{ $rev->notes }} <span class="mono">({{ $rev->author->name }})</span>
                </div>
              @endforeach
            </div>
          @endforeach
        </div>

        <!-- TAB 2: Schedules -->
        <div class="tab-panel" data-tab-panel="schedules">
          @forelse ($thesis->schedules as $sched)
            <div class="dd-row">
              <div class="dd-row-top">
                <div>
                  <strong>{{ $sched->scheduled_at->format('d M Y, H:i') }} WIB</strong>
                  <div style="font-size:13px; color:var(--ink-2); margin-top:2px;">{{ $sched->agenda }}</div>
                  <div class="mono" style="margin-top:2px;">{{ strtoupper($sched->mode) }} · {{ $sched->location_or_link }}</div>
                </div>
                <span class="dd-pill {{ $sched->status === 'disetujui' || $sched->status === 'selesai' ? 'pill-ok' : ($sched->status === 'ditolak' ? 'pill-err' : 'pill-blue') }}">{{ $sched->status }}</span>
              </div>
            </div>
          @empty
            <p class="dd-card-sub">Belum ada jadwal bimbingan.</p>
          @endforelse
        </div>

        <!-- TAB 3: Logbook -->
        <div class="tab-panel" data-tab-panel="logbook">
          @forelse ($thesis->logs as $log)
            <div class="dd-row">
              <div class="dd-row-top">
                <div>
                  <strong>Sesi #{{ $log->session_number }} · {{ $log->meeting_date->format('d M Y') }}</strong>
                  <div style="font-size:13px; color:var(--ink-2); margin-top:2px;">{{ $log->discussion_summary }}</div>
                  @if ($log->action_items)
                    <div class="mono" style="margin-top:2px;">Tindak lanjut: {{ $log->action_items }}</div>
                  @endif
                </div>
                <span class="dd-pill {{ $log->verified_by_lecturer ? 'pill-ok' : 'pill-warn' }}">
                  {{ $log->verified_by_lecturer ? 'Terverifikasi' : 'Menunggu' }}
                </span>
              </div>
            </div>
          @empty
            <p class="dd-card-sub">Belum ada catatan logbook.</p>
          @endforelse
        </div>
      </section>
    </div>

    <!-- RIGHT ANALYTICS & ACTIVITY COLUMN -->
    <div class="dd-col">
      <!-- Concentric Progress Ring Card (DealDeck Product Statistic style) -->
      <section class="dd-card">
        <div class="dd-card-head">
          <div>
            <h3 class="dd-card-title">Statistik Progres</h3>
            <p class="dd-card-sub">Distribusi status bab &amp; logbook Anda</p>
          </div>
          <span class="dd-pill pill-blue">Live</span>
        </div>

        <div class="ring-wrap">
          <svg width="132" height="132" viewBox="0 0 132 132" aria-label="Grafik cincin progres skripsi">
            <g transform="rotate(-90 66 66)">
              <!-- Outer Ring: Bab ACC -->
              <circle cx="66" cy="66" r="52" fill="none" stroke="#eef1f7" stroke-width="9" />
              <circle cx="66" cy="66" r="52" fill="none" stroke="#4556f5" stroke-width="9" stroke-linecap="round"
                stroke-dasharray="{{ number_format($c1, 2, '.', '') }}"
                stroke-dashoffset="{{ number_format($off1, 2, '.', '') }}"
                data-ring-offset="{{ number_format($off1, 2, '.', '') }}" />
              <!-- Middle Ring: Logbook Verified -->
              <circle cx="66" cy="66" r="40" fill="none" stroke="#eef1f7" stroke-width="8" />
              <circle cx="66" cy="66" r="40" fill="none" stroke="#10b981" stroke-width="8" stroke-linecap="round"
                stroke-dasharray="{{ number_format($c2, 2, '.', '') }}"
                stroke-dashoffset="{{ number_format($off2, 2, '.', '') }}"
                data-ring-offset="{{ number_format($off2, 2, '.', '') }}" />
              <!-- Inner Ring: Active Chapters -->
              <circle cx="66" cy="66" r="28" fill="none" stroke="#eef1f7" stroke-width="8" />
              <circle cx="66" cy="66" r="28" fill="none" stroke="#f59e0b" stroke-width="8" stroke-linecap="round"
                stroke-dasharray="{{ number_format($c3, 2, '.', '') }}"
                stroke-dashoffset="{{ number_format($off3, 2, '.', '') }}"
                data-ring-offset="{{ number_format($off3, 2, '.', '') }}" />
            </g>
          </svg>
          <div>
            <div class="ring-stat-num" data-count-to="{{ $thesis->progress_percent }}" data-count-suffix="%">{{ $thesis->progress_percent }}%</div>
            <div class="dd-card-sub" style="margin-bottom:8px;">Kelulusan Bab</div>
            <span class="dd-pill pill-ok">{{ $approvedCount }} dari {{ $totalChapters }} ACC</span>
          </div>
        </div>

        <div class="ring-legend">
          <div class="ring-legend-row">
            <span><span class="ring-dot" style="background:#4556f5;"></span>Bab Disetujui</span>
            <span class="tnum">{{ $approvedCount }} Bab <span class="dd-pill pill-ok" style="margin-left:6px;">ACC</span></span>
          </div>
          <div class="ring-legend-row">
            <span><span class="ring-dot" style="background:#f59e0b;"></span>Diajukan / Revisi</span>
            <span class="tnum">{{ $inProgressCount }} Bab <span class="dd-pill pill-warn" style="margin-left:6px;">Proses</span></span>
          </div>
          <div class="ring-legend-row">
            <span><span class="ring-dot" style="background:#10b981;"></span>Logbook Terparaf</span>
            <span class="tnum">{{ $verifiedLogs }}/{{ $totalLogs }} <span class="dd-pill pill-blue" style="margin-left:6px;">Sesi</span></span>
          </div>
        </div>
      </section>

      <!-- Next Guidance Card -->
      <section class="dd-card">
        <div class="dd-card-head">
          <div>
            <h3 class="dd-card-title">Bimbingan Berikutnya</h3>
            <p class="dd-card-sub">Agenda terdekat bersama pembimbing</p>
          </div>
          <button type="button" class="btn btn-xs" data-open-drawer="drawerSchedule">Atur</button>
        </div>

        @if ($nextSchedule)
          <div class="dd-row" style="margin-bottom:0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
              <strong>{{ $nextSchedule->scheduled_at->format('d M Y · H:i') }} WIB</strong>
              <span class="dd-pill pill-blue">{{ $nextSchedule->status }}</span>
            </div>
            <div style="font-size:13px; color:var(--ink-2);">{{ $nextSchedule->agenda }}</div>
            <div class="mono" style="margin-top:4px;">{{ strtoupper($nextSchedule->mode) }} · {{ $nextSchedule->location_or_link }}</div>
          </div>
        @else
          <p class="dd-card-sub">Belum ada jadwal mendatang. Klik tombol <strong>+ Jadwal</strong> untuk mengajukan.</p>
        @endif
      </section>
    </div>
  </div>
  </div><!-- /VIEW 1: overview -->

  <!-- VIEW 2: PROGRES BAB (Dedicated Page) -->
  <section class="tab-panel" data-view-panel="chapters">
    <div class="dd-card">
      <div class="dd-card-head">
        <div>
          <h2 class="dd-card-title">Daftar Lengkap 7 Tahap Bab Skripsi</h2>
          <p class="dd-card-sub">{{ $thesis->title }} · {{ $approvedCount }}/{{ $totalChapters }} Bab ACC ({{ $thesis->progress_percent }}%)</p>
        </div>
        <span class="dd-pill pill-blue">{{ $thesis->progress_percent }}% Selesai</span>
      </div>

      @foreach ($thesis->chapters as $chapter)
        <div class="dd-row">
          <div class="dd-row-top">
            <div class="dd-row-left">
              <span class="mono" style="width:72px; flex-shrink:0;">{{ $chapter->chapter_code }}</span>
              <div>
                <strong style="font-size:14px; color:var(--ink);">{{ $chapter->chapter_name }}</strong>
                @if ($chapter->student_note)
                  <div style="font-size:12px; color:var(--muted); margin-top:2px;">Catatan Anda: {{ $chapter->student_note }}</div>
                @endif
              </div>
            </div>
            <div class="dd-row-right">
              <span class="dd-pill {{ $chapter->status === 'disetujui' ? 'pill-ok' : ($chapter->status === 'revisi' ? 'pill-warn' : ($chapter->status === 'diajukan' ? 'pill-blue' : 'pill-muted')) }}">
                {{ $chapter->status }}
              </span>
              @if ($chapter->document_url)
                <a href="{{ $chapter->document_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs">Buka File &nearr;</a>
              @endif
              @if ($chapter->status !== 'disetujui')
                <button
                  type="button"
                  class="btn btn-primary btn-xs"
                  data-open-drawer="drawerChapter"
                  data-chapter-action="{{ route('chapters.submit', $chapter) }}"
                  data-chapter-name="{{ $chapter->chapter_name }}"
                  data-chapter-url="{{ $chapter->document_url }}"
                  data-chapter-note="{{ $chapter->student_note }}"
                >
                  {{ $chapter->status === 'belum' ? 'Ajukan Bab' : 'Perbarui Dokumen' }}
                </button>
              @endif
            </div>
          </div>
          @foreach ($chapter->revisions as $rev)
            <div class="dd-rev {{ $rev->status === 'resolved' ? 'is-resolved' : '' }}">
              <strong>[{{ $rev->version_label }} · {{ strtoupper($rev->status) }}]</strong>
              {{ $rev->notes }} <span class="mono">({{ $rev->author->name }})</span>
            </div>
          @endforeach
        </div>
      @endforeach
    </div>
  </section>

  <!-- VIEW 3: JADWAL BIMBINGAN (Dedicated Page) -->
  <section class="tab-panel" data-view-panel="schedules">
    <div class="dd-card">
      <div class="dd-card-head">
        <div>
          <h2 class="dd-card-title">Jadwal &amp; Riwayat Bimbingan</h2>
          <p class="dd-card-sub">Pembimbing: <strong>{{ $thesis->supervisor->name }}</strong> ({{ $thesis->schedules->count() }} jadwal tercatat)</p>
        </div>
        <button type="button" class="btn btn-primary" data-open-drawer="drawerSchedule">+ Ajukan Jadwal Baru</button>
      </div>

      @forelse ($thesis->schedules as $sched)
        <div class="dd-row">
          <div class="dd-row-top">
            <div>
              <strong style="font-size:14px;">{{ $sched->scheduled_at->format('d M Y · H:i') }} WIB</strong>
              <div style="font-size:13.5px; color:var(--ink-2); margin-top:3px;">{{ $sched->agenda }}</div>
              <div class="mono" style="margin-top:4px;">{{ strtoupper($sched->mode) }} · {{ $sched->location_or_link }}</div>
              @if ($sched->lecturer_note)
                <div style="font-size:12.5px; color:var(--muted); margin-top:4px;">Catatan Dosen: {{ $sched->lecturer_note }}</div>
              @endif
            </div>
            <span class="dd-pill {{ $sched->status === 'disetujui' || $sched->status === 'selesai' ? 'pill-ok' : ($sched->status === 'ditolak' ? 'pill-err' : 'pill-blue') }}">{{ $sched->status }}</span>
          </div>
        </div>
      @empty
        <p class="dd-card-sub">Belum ada jadwal bimbingan. Klik <strong>+ Ajukan Jadwal Baru</strong> untuk memulai.</p>
      @endforelse
    </div>
  </section>

  <!-- VIEW 4: LOGBOOK DIGITAL (Dedicated Page) -->
  <section class="tab-panel" data-view-panel="logbook">
    <div class="dd-card">
      <div class="dd-card-head">
        <div>
          <h2 class="dd-card-title">Logbook Bimbingan Digital</h2>
          <p class="dd-card-sub">{{ $verifiedLogs }} dari {{ $totalLogs }} sesi sudah diparaf digital oleh dosen pembimbing</p>
        </div>
        <div style="display:flex; gap:8px;">
          <a href="{{ route('logbook.print', $thesis) }}" target="_blank" class="btn">Cetak Kartu Kendali A4</a>
          <button type="button" class="btn btn-primary" data-open-drawer="drawerLog">+ Catat Sesi Bimbingan</button>
        </div>
      </div>

      @forelse ($thesis->logs as $log)
        <div class="dd-row">
          <div class="dd-row-top">
            <div>
              <strong style="font-size:14px;">Pertemuan #{{ $log->session_number }} · {{ $log->meeting_date->format('d M Y') }}</strong>
              @if ($log->chapter)
                <span class="dd-pill pill-muted" style="margin-left:6px;">{{ $log->chapter->chapter_code }}</span>
              @endif
              <div style="font-size:13.5px; color:var(--ink-2); margin-top:4px;">{{ $log->discussion_summary }}</div>
              @if ($log->action_items)
                <div class="mono" style="margin-top:4px;">Tindak lanjut: {{ $log->action_items }}</div>
              @endif
            </div>
            <span class="dd-pill {{ $log->verified_by_lecturer ? 'pill-ok' : 'pill-warn' }}">
              {{ $log->verified_by_lecturer ? 'Terverifikasi' : 'Menunggu Paraf' }}
            </span>
          </div>
        </div>
      @empty
        <p class="dd-card-sub">Belum ada entri logbook. Klik <strong>+ Catat Sesi Bimbingan</strong> untuk menambahkan.</p>
      @endforelse
    </div>
  </section>

  <!-- SLIDE-OVER DRAWERS -->
  <div class="drawer-backdrop" id="drawerChapter" aria-hidden="true">
    <div class="drawer-panel" role="dialog" aria-modal="true">
      <div class="drawer-head">
        <h3 data-drawer-chapter-title>Ajukan Bab</h3>
        <button type="button" class="btn btn-xs" data-close-drawer>Tutup</button>
      </div>
      <form method="POST" action="#">
        @csrf
        <div class="field">
          <label for="ch_url">Link Dokumen (Google Drive / PDF)</label>
          <input id="ch_url" type="url" name="document_url" required class="input" placeholder="https://drive.google.com/..." />
        </div>
        <div class="field">
          <label for="ch_note">Catatan Progres / Revisi</label>
          <input id="ch_note" type="text" name="student_note" class="input" placeholder="Ringkasan perubahan yang sudah diperbaiki" />
        </div>
        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:16px;">
          <button type="button" class="btn" data-close-drawer>Batal</button>
          <button type="submit" class="btn btn-primary">Kirim ke Dosen</button>
        </div>
      </form>
    </div>
  </div>

  <div class="drawer-backdrop" id="drawerSchedule" aria-hidden="true">
    <div class="drawer-panel" role="dialog" aria-modal="true">
      <div class="drawer-head">
        <h3>Ajukan Jadwal Bimbingan</h3>
        <button type="button" class="btn btn-xs" data-close-drawer>Tutup</button>
      </div>
      <form method="POST" action="{{ route('schedules.store') }}">
        @csrf
        <div class="field">
          <label for="scheduled_at">Tanggal &amp; Jam</label>
          <input id="scheduled_at" type="datetime-local" name="scheduled_at" required class="input" />
        </div>
        <div class="field">
          <label for="mode">Mode</label>
          <select id="mode" name="mode" class="input">
            <option value="offline">Offline (Kampus)</option>
            <option value="online">Online (Meet / Zoom)</option>
          </select>
        </div>
        <div class="field">
          <label for="agenda">Agenda Bimbingan</label>
          <input id="agenda" type="text" name="agenda" required class="input" placeholder="Contoh: Review ERD Bab III &amp; demo API" />
        </div>
        <div class="field">
          <label for="location_or_link">Ruang / Link Meeting</label>
          <input id="location_or_link" type="text" name="location_or_link" class="input" placeholder="Ruang Dosen FIKOM Lt. 3 atau link Meet" />
        </div>
        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:16px;">
          <button type="button" class="btn" data-close-drawer>Batal</button>
          <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="drawer-backdrop" id="drawerLog" aria-hidden="true">
    <div class="drawer-panel" role="dialog" aria-modal="true">
      <div class="drawer-head">
        <h3>Catat Logbook Bimbingan</h3>
        <button type="button" class="btn btn-xs" data-close-drawer>Tutup</button>
      </div>
      <form method="POST" action="{{ route('logs.store') }}">
        @csrf
        <div class="field">
          <label for="meeting_date">Tanggal Bimbingan</label>
          <input id="meeting_date" type="date" name="meeting_date" value="{{ now()->toDateString() }}" required class="input" />
        </div>
        <div class="field">
          <label for="chapter_id">Bab Terkait</label>
          <select id="chapter_id" name="chapter_id" class="input">
            @foreach ($thesis->chapters as $ch)
              <option value="{{ $ch->id }}">{{ $ch->chapter_code }} - {{ $ch->chapter_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="discussion_summary">Ringkasan Diskusi</label>
          <textarea id="discussion_summary" name="discussion_summary" rows="3" required class="input" placeholder="Materi yang dibahas pada sesi bimbingan"></textarea>
        </div>
        <div class="field">
          <label for="action_items">Tindak Lanjut / Revisi</label>
          <input id="action_items" type="text" name="action_items" class="input" placeholder="Target sebelum pertemuan berikutnya" />
        </div>
        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:16px;">
          <button type="button" class="btn" data-close-drawer>Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Logbook</button>
        </div>
      </form>
    </div>
  </div>
@endif
@endsection

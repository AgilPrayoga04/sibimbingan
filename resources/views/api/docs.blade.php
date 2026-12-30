@extends('layouts.app')

@section('title', 'REST API Playground')
@section('page-title', 'REST API /v1 Playground')

@section('sidebar-cta')
  <a href="{{ route('dashboard') }}" class="dd-spot-btn">&larr; Kembali ke Dashboard</a>
@endsection

@section('header-actions')
  <a href="{{ route('dashboard') }}" class="dd-icon-btn">&larr; Dashboard</a>
  <a href="/api/v1/health" target="_blank" class="dd-icon-btn">Raw JSON &nearr;</a>
@endsection

@section('content')
<div class="dd-bento">
  <!-- LEFT: Endpoint List & Interactive Triggers -->
  <div class="dd-col">
    <section class="dd-card">
      <div class="dd-card-head">
        <div>
          <h2 class="dd-card-title">Live Endpoint Tester</h2>
          <p class="dd-card-sub">Klik tombol <strong>Test</strong> untuk memanggil endpoint Laravel asli dan melihat respons JSON di kanan</p>
        </div>
        <span class="dd-pill pill-ok">v1.0.0 Active</span>
      </div>

      <div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center; padding:12px 14px; border-radius:14px; background:var(--surface-soft); margin-bottom:14px;">
        <span class="mono" style="font-weight:700; color:var(--ink);">Akun Login API:</span>
        <select id="apiRoleSelect" class="input" style="width:auto; min-width:210px; padding:6px 10px;">
          <option value="mahasiswa@sibimbingan.test">mahasiswa@sibimbingan.test (Mahasiswa)</option>
          <option value="dosen@sibimbingan.test">dosen@sibimbingan.test (Dosen)</option>
          <option value="admin@sibimbingan.test">admin@sibimbingan.test (Admin)</option>
        </select>
        <button type="button" class="btn btn-primary btn-xs" id="btnApiLogin">1. Login &amp; Ambil Token</button>
      </div>

      <div style="padding:10px 14px; border-radius:12px; background:#f8fafc; border:1px solid var(--border); margin-bottom:14px; display:flex; align-items:center; justify-content:space-between; gap:10px;">
        <div style="min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
          <span class="mono">Bearer Token: </span>
          <strong class="mono" id="activeTokenDisplay" style="color:var(--primary);">Belum login (klik tombol di atas)</strong>
        </div>
        <button type="button" class="btn btn-xs" id="btnCopyToken">Copy</button>
      </div>

      @php
        $endpoints = [
          ['GET', '/api/v1/health', 'Public', 'Cek status server API', true],
          ['POST', '/api/v1/auth/login', 'Public', 'Autentikasi & terbitkan Bearer token', true],
          ['GET', '/api/v1/me', 'Bearer', 'Profil user terautentikasi', true],
          ['GET', '/api/v1/theses', 'Bearer', 'Daftar skripsi sesuai role (RBAC)', true],
          ['GET', '/api/v1/theses/1', 'Bearer', 'Detail skripsi + 7 bab + revisi + jadwal + logbook', true],
          ['POST', '/api/v1/theses/{id}/schedules', 'Bearer', 'Ajukan jadwal bimbingan baru', false],
          ['PATCH', '/api/v1/schedules/{id}/status', 'Dosen/Admin', 'Setujui / tolak / selesaikan jadwal', false],
          ['POST', '/api/v1/theses/{id}/logs', 'Bearer', 'Catat sesi logbook bimbingan baru', false],
          ['PATCH', '/api/v1/logs/{id}/verify', 'Dosen/Admin', 'Verifikasi / paraf digital logbook', false],
          ['PATCH', '/api/v1/chapters/{id}/review', 'Dosen/Admin', 'ACC atau minta revisi bab (+ auto hitung progres)', false],
        ];
      @endphp

      @foreach ($endpoints as [$method, $path, $auth, $desc, $testable])
        <div class="dd-row">
          <div class="dd-row-top">
            <div class="dd-row-left">
              <span class="dd-pill {{ $method === 'GET' ? 'pill-ok' : ($method === 'POST' ? 'pill-blue' : 'pill-warn') }}" style="min-width:56px; justify-content:center;">
                {{ $method }}
              </span>
              <div style="min-width:0;">
                <div class="mono" style="color:var(--ink); font-weight:600;">{{ $path }}</div>
                <div style="font-size:12px; color:var(--muted);">{{ $desc }}</div>
              </div>
            </div>
            <div class="dd-row-right">
              <span class="dd-pill pill-muted">{{ $auth }}</span>
              @if ($testable)
                <button type="button" class="btn btn-xs" data-api-test="{{ $method }}|{{ $path }}">Test</button>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </section>
  </div>

  <!-- RIGHT: Live JSON Response Console -->
  <div class="dd-col">
    <section class="dd-card" style="position:sticky; top:18px;">
      <div class="dd-card-head">
        <div>
          <h3 class="dd-card-title">Live Response Output</h3>
          <p class="dd-card-sub" id="apiMetaLine">Klik tombol Test pada endpoint di kiri</p>
        </div>
        <span class="dd-pill pill-muted" id="apiStatusPill">IDLE</span>
      </div>

      <pre id="apiResponseBox" style="margin:0; padding:16px; border-radius:14px; background:#12141c; color:#e2e8f0; font-family:'JetBrains Mono',monospace; font-size:11.5px; line-height:1.55; max-height:540px; overflow:auto; white-space:pre-wrap; word-break:break-word;">{
  "hint": "Klik 'Test' pada GET /api/v1/health atau klik '1. Login & Ambil Token' untuk mencoba endpoint terautentikasi."
}</pre>
    </section>
  </div>
</div>

<script>
  (function () {
    let bearerToken = '';
    const box = document.getElementById('apiResponseBox');
    const pill = document.getElementById('apiStatusPill');
    const meta = document.getElementById('apiMetaLine');
    const tokenEl = document.getElementById('activeTokenDisplay');
    const roleSelect = document.getElementById('apiRoleSelect');

    async function callApi(method, path) {
      const started = performance.now();
      pill.textContent = '...';
      pill.className = 'dd-pill pill-blue';
      meta.textContent = `${method} ${path}`;

      const headers = { 'Accept': 'application/json' };
      if (bearerToken && path !== '/api/v1/health' && path !== '/api/v1/auth/login') {
        headers['Authorization'] = `Bearer ${bearerToken}`;
      }

      const opts = { method, headers };
      if (path === '/api/v1/auth/login') {
        headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify({
          email: roleSelect?.value || 'mahasiswa@sibimbingan.test',
          password: 'password123',
        });
      }

      try {
        const res = await fetch(path, opts);
        const ms = Math.round(performance.now() - started);
        const data = await res.json();

        if (path === '/api/v1/auth/login' && res.ok && data.access_token) {
          bearerToken = data.access_token;
          tokenEl.textContent = bearerToken;
        }

        pill.textContent = `HTTP ${res.status}`;
        pill.className = res.ok ? 'dd-pill pill-ok' : 'dd-pill pill-err';
        meta.textContent = `${method} ${path} · ${ms} ms`;
        box.textContent = JSON.stringify(data, null, 2);
      } catch (err) {
        pill.textContent = 'ERROR';
        pill.className = 'dd-pill pill-err';
        box.textContent = JSON.stringify({ error: String(err) }, null, 2);
      }
    }

    document.getElementById('btnApiLogin')?.addEventListener('click', () => {
      callApi('POST', '/api/v1/auth/login');
    });

    document.getElementById('btnCopyToken')?.addEventListener('click', () => {
      if (!bearerToken) return;
      navigator.clipboard?.writeText(bearerToken);
      const btn = document.getElementById('btnCopyToken');
      btn.textContent = 'Copied!';
      setTimeout(() => { btn.textContent = 'Copy'; }, 1200);
    });

    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-api-test]');
      if (!btn) return;
      const [method, path] = btn.dataset.apiTest.split('|');
      callApi(method, path);
    });

    // Auto-run health check on load so output is immediately live
    callApi('GET', '/api/v1/health');
  })();
</script>
@endsection

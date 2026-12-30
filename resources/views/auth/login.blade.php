@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div style="min-height:100vh; background:var(--canvas); display:flex; align-items:center; justify-content:center; padding:24px;">
  <div style="width:100%; max-width:920px; background:var(--surface); border-radius:26px; padding:14px; box-shadow:0 20px 50px rgba(17,24,39,0.08); display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:14px;">
    <!-- Left Royal-Indigo Spotlight Panel -->
    <div style="border-radius:20px; padding:32px; background:linear-gradient(145deg, #4d5df7 0%, #3746de 60%, #1e277a 100%); color:#ffffff; display:flex; flex-direction:column; justify-content:space-between; gap:28px;">
      <div style="display:flex; align-items:center; gap:10px; font-weight:800; font-size:17px;">
        <img src="/images/sibimbingan-logo.jpg" alt="Logo SiBimbingan" width="36" height="36" style="width:36px; height:36px; border-radius:11px; object-fit:cover; display:block; border:1px solid rgba(255,255,255,0.28);" />
        <span>SiBimbingan</span>
      </div>

      <div>
        <span class="dd-pill" style="background:rgba(255,255,255,0.18); color:#fff; margin-bottom:14px;">Laravel 11 · S1 Sistem Informasi UIGM</span>
        <h1 style="margin:0 0 10px; font-size:28px; font-weight:800; line-height:1.18; letter-spacing:-0.025em;">
          Pantau Progres Skripsi &amp; Logbook dalam Satu Dashboard.
        </h1>
        <p style="margin:0; font-size:13.5px; color:rgba(255,255,255,0.82); line-height:1.6;">
          Kelola pengajuan bab Proposal hingga Sidang, catatan revisi dosen per versi, jadwal bimbingan, serta cetak Kartu Kendali A4 otomatis.
        </p>
      </div>

      <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:8px;">
        <div style="padding:11px; border-radius:13px; background:rgba(255,255,255,0.12);">
          <div style="font-size:17px; font-weight:800;">7 Bab</div>
          <div style="font-size:11px; color:rgba(255,255,255,0.78);">Proposal - Sidang</div>
        </div>
        <div style="padding:11px; border-radius:13px; background:rgba(255,255,255,0.12);">
          <div style="font-size:17px; font-weight:800;">3 Role</div>
          <div style="font-size:11px; color:rgba(255,255,255,0.78);">Mhs, Dosen, Admin</div>
        </div>
        <div style="padding:11px; border-radius:13px; background:rgba(255,255,255,0.12);">
          <div style="font-size:17px; font-weight:800;">API v1</div>
          <div style="font-size:11px; color:rgba(255,255,255,0.78);">Bearer JSON</div>
        </div>
      </div>
    </div>

    <!-- Right Clean Form -->
    <div style="padding:28px 26px; display:flex; flex-direction:column; justify-content:center;">
      <h2 style="margin:0 0 4px; font-size:21px; font-weight:800; letter-spacing:-0.02em;">Masuk ke Portal</h2>
      <p style="margin:0 0 20px; font-size:13px; color:var(--muted);">Gunakan akun kampus atau pilih akses demo 1-klik di bawah.</p>

      @if ($errors->any())
        <div class="flash flash-err" role="alert">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <div class="field">
          <label for="email">Email Kampus</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input" placeholder="mahasiswa@sibimbingan.test" />
        </div>
        <div class="field">
          <label for="password">Kata Sandi</label>
          <input id="password" type="password" name="password" required class="input" placeholder="••••••••" />
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; padding:11px; border-radius:12px; margin-top:4px; box-shadow:var(--shadow-primary);">Masuk Sekarang</button>
      </form>

      <div style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
        <div class="mono" style="margin-bottom:10px;">DEMO CEPAT (3 ROLE)</div>
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:8px;">
          <form method="POST" action="{{ route('demo.login', 'mahasiswa') }}">
            @csrf
            <button type="submit" class="btn" style="width:100%;">Mahasiswa</button>
          </form>
          <form method="POST" action="{{ route('demo.login', 'dosen') }}">
            @csrf
            <button type="submit" class="btn" style="width:100%;">Dosen</button>
          </form>
          <form method="POST" action="{{ route('demo.login', 'admin') }}">
            @csrf
            <button type="submit" class="btn" style="width:100%;">Admin</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

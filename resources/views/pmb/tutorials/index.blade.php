@extends('layouts.pmb-public')

@section('title', 'Pusat Panduan & Tutorial PMB | Universitas Cipta Wacana')
@section('meta_description', 'Panduan langkah demi langkah penggunaan sistem PMB XRPL Feeder untuk seluruh peran pengguna, mulai dari calon mahasiswa hingga pimpinan.')
@section('canonical_url', route('tutorial.index'))

@push('styles')
<style>
    :root {
        --cwcu-red: #d71920;
        --cwcu-deep: #8d1118;
        --cwcu-ink: #203d48;
        --cwcu-muted: #6d7b80;
    }
    body {
        color: var(--cwcu-ink);
        background: #fdfaf9;
    }
    .tutorial-nav {
        border-bottom: 1px solid #eee;
        background: #fff;
    }
    .tutorial-nav .container {
        min-height: 72px;
    }
    .tutorial-logo {
        width: 48px;
        height: 48px;
        object-fit: contain;
    }
    .tutorial-title {
        color: #263d43;
        font-weight: 800;
        line-height: 1.1;
    }
    .tutorial-title small {
        display: block;
        margin-top: .25rem;
        color: var(--cwcu-muted);
        font-size: .65rem;
        letter-spacing: .08em;
    }
    .tutorial-hero {
        position: relative;
        overflow: hidden;
        padding: clamp(2.5rem, 5vw, 4rem) 0;
        background: linear-gradient(110deg, #8d1118, #d71920 65%, #ea3b33);
        color: #fff;
    }
    .tutorial-hero::after {
        position: absolute;
        width: 380px;
        height: 380px;
        right: -80px;
        top: -200px;
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 50%;
        box-shadow: 0 0 0 40px rgba(255, 255, 255, .04), 0 0 0 80px rgba(255, 255, 255, .04);
        content: '';
    }
    .tutorial-hero .container {
        position: relative;
        z-index: 1;
    }
    .tutorial-hero h1 {
        max-width: 720px;
        margin: .8rem 0;
        color: #fff;
        font-size: clamp(2rem, 3.8vw, 3.2rem);
        font-weight: 850;
        letter-spacing: -.03em;
    }
    .tutorial-hero p {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .9);
        font-size: 1.05rem;
        line-height: 1.7;
    }
    .tutorial-main {
        padding: 3rem 0 4.5rem;
    }
    .role-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.5rem;
        border: 1px solid #f0e3e1;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 8px 24px rgba(70, 32, 30, .05);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        text-decoration: none;
        color: inherit;
    }
    .role-card:hover {
        transform: translateY(-5px);
        border-color: #e6b7b4;
        box-shadow: 0 16px 32px rgba(115, 33, 31, .12);
        color: inherit;
    }
    .role-card-icon {
        display: grid;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        place-items: center;
        border-radius: 14px;
        font-size: 1.6rem;
        margin-bottom: 1rem;
    }
    .bg-icon-violet { background: #f3e8ff; color: #7c3aed; }
    .bg-icon-blue { background: #e0f2fe; color: #0284c7; }
    .bg-icon-green { background: #dcfce7; color: #16a34a; }
    .bg-icon-cyan { background: #cffafe; color: #0891b2; }
    .bg-icon-amber { background: #fef3c7; color: #d97706; }
    .bg-icon-red { background: #fee2e2; color: #dc2626; }

    .role-card h2 {
        font-size: 1.2rem;
        font-weight: 800;
        margin-bottom: .4rem;
        color: var(--cwcu-ink);
    }
    .role-card-subtitle {
        font-size: .88rem;
        font-weight: 600;
        color: #556970;
        margin-bottom: .75rem;
    }
    .role-card-desc {
        font-size: .84rem;
        color: var(--cwcu-muted);
        line-height: 1.6;
        margin-bottom: 1.25rem;
        flex-grow: 1;
    }
    .role-card-action {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-size: .86rem;
        font-weight: 700;
        color: var(--cwcu-red);
    }
    .role-search {
        max-width: 380px;
        padding: .7rem 1.1rem;
        border: 1px solid #eadbd9;
        border-radius: .8rem;
        background: #fff;
        outline: none;
        font-size: .92rem;
    }
    .role-search:focus {
        border-color: var(--cwcu-red);
        box-shadow: 0 0 0 3px rgba(215, 25, 32, .12);
    }
    .quick-table {
        background: #fff;
        border-radius: 1rem;
        border: 1px solid #f0e3e1;
        overflow: hidden;
    }
    .quick-table th {
        background: #fdf3f2;
        color: var(--cwcu-ink);
        font-weight: 700;
        padding: 1rem 1.25rem;
        border: none;
    }
    .quick-table td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-top: 1px solid #f6ecea;
    }
</style>
@endpush

@section('content')
@php
    $startUrl = auth()->check() ? route('pmb.index') : route('login');
    $colorMap = [
        'ac-violet' => 'bg-icon-violet',
        'ac-blue'   => 'bg-icon-blue',
        'ac-green'  => 'bg-icon-green',
        'ac-cyan'   => 'bg-icon-cyan',
        'ac-amber'  => 'bg-icon-amber',
        'ac-red'    => 'bg-icon-red',
    ];
@endphp
<header class="tutorial-nav">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a class="d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
            <img class="tutorial-logo" src="{{ asset('logo.png') }}" alt="Logo Universitas Cipta Wacana">
            <span class="tutorial-title">Universitas Cipta Wacana<small>PORTAL PENERIMAAN MAHASISWA BARU</small></span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a class="btn btn-outline-secondary rounded-pill px-3" href="{{ route('home') }}"><i class="ti ti-arrow-left me-1"></i>Beranda PMB</a>
            <a class="btn btn-danger rounded-pill px-3" href="{{ $startUrl }}">{{ auth()->check() ? 'Pendaftaran saya' : 'Masuk / Daftar' }}</a>
        </div>
    </div>
</header>

<section class="tutorial-hero">
    <div class="container">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-20 text-white small fw-bold mb-2">
            <i class="ti ti-book"></i> User Manual &amp; Panduan Operasional
        </div>
        <h1>Panduan Penggunaan Sistem PMB</h1>
        <p>Petunjuk langkah demi langkah menjalankan seluruh modul dan fitur aplikasi untuk masing-masing peran pengguna.</p>
    </div>
</section>

<main class="tutorial-main">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Pilih Peran Pengguna</h2>
                <p class="text-muted small mb-0">Klik kartu di bawah untuk membaca panduan detail langkah demi langkah.</p>
            </div>
            <input type="text" id="roleSearch" class="role-search" placeholder="Cari nama role atau topik...">
        </div>

        <div class="row g-4" id="roleGrid">
            @foreach($tutorials as $slug => $item)
                <div class="col-12 col-md-6 col-lg-4 role-item" data-keywords="{{ strtolower($item['role'] . ' ' . $item['subtitle'] . ' ' . $item['description']) }}">
                    <a href="{{ route('tutorial.show', ['role' => $slug]) }}" class="role-card">
                        <div class="role-card-icon {{ $colorMap[$item['color_class'] ?? ''] ?? 'bg-icon-blue' }}">
                            <span>{{ $item['icon'] }}</span>
                        </div>
                        <h2>{{ $item['role'] }}</h2>
                        <div class="role-card-subtitle">{{ $item['subtitle'] }}</div>
                        <p class="role-card-desc">{{ Str::limit($item['description'], 130) }}</p>
                        <div class="role-card-action">
                            <span>Buka Panduan Lengkap</span>
                            <i class="ti ti-arrow-right"></i>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-5">
            <h3 class="h5 fw-bold mb-3"><i class="ti ti-table me-2 text-danger"></i>Matriks Akses Cepat per Role</h3>
            <div class="table-responsive quick-table shadow-sm">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Peran / Role</th>
                            <th>Halaman Utama</th>
                            <th>Jumlah Tahapan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tutorials as $slug => $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fs-5">{{ $item['icon'] }}</span>
                                        <strong>{{ $item['role'] }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <code>{{ $item['pages'][0]['url'] ?? '/dashboard' }}</code>
                                    <small class="text-muted d-block">{{ $item['pages'][0]['name'] ?? '' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ count($item['sections'] ?? []) }} Modul Panduan</span>
                                </td>
                                <td>
                                    <a href="{{ route('tutorial.show', ['role' => $slug]) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">
                                        Lihat Panduan <i class="ti ti-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<footer class="py-4 border-top bg-white text-center text-muted small">
    <div class="container">
        <p class="mb-1"><strong>Universitas (UK) Cipta Wacana</strong> — Penerimaan Mahasiswa Baru</p>
        <p class="mb-0">Dokumentasi operasional sistem PMB XRPL Feeder.</p>
    </div>
</footer>

@push('scripts')
<script>
    document.getElementById('roleSearch').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        const items = document.querySelectorAll('.role-item');
        items.forEach(item => {
            const keywords = item.getAttribute('data-keywords') || '';
            if (keywords.includes(query)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
@endpush
@endsection

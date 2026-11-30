@extends('layouts.pmb-public')

@section('title', 'Panduan ' . $tutorial['role'] . ' | PMB Universitas Cipta Wacana')
@section('meta_description', $tutorial['subtitle'] . ' — Panduan langkah demi langkah sistem PMB XRPL Feeder.')
@section('canonical_url', route('tutorial.show', ['role' => $currentRole]))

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
    .tutorial-detail-hero {
        position: relative;
        overflow: hidden;
        padding: clamp(2rem, 4vw, 3.5rem) 0;
        background: linear-gradient(110deg, #8d1118, #d71920 65%, #ea3b33);
        color: #fff;
    }
    .tutorial-detail-hero::after {
        position: absolute;
        width: 320px;
        height: 320px;
        right: -60px;
        top: -160px;
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 50%;
        box-shadow: 0 0 0 35px rgba(255, 255, 255, .04), 0 0 0 70px rgba(255, 255, 255, .04);
        content: '';
    }
    .tutorial-detail-hero .container {
        position: relative;
        z-index: 1;
    }
    .tutorial-detail-hero h1 {
        margin: .6rem 0;
        color: #fff;
        font-size: clamp(1.85rem, 3.5vw, 2.85rem);
        font-weight: 850;
        letter-spacing: -.03em;
    }
    .tutorial-detail-hero p {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .9);
        font-size: 1.05rem;
        line-height: 1.6;
    }
    .role-switcher .dropdown-menu {
        max-height: 380px;
        overflow-y: auto;
    }
    .sticky-toc {
        position: sticky;
        top: 20px;
        background: #fff;
        border-radius: 1rem;
        border: 1px solid #f0e3e1;
        padding: 1.25rem;
        box-shadow: 0 4px 16px rgba(70, 32, 30, .04);
    }
    .sticky-toc a {
        display: block;
        padding: .45rem .65rem;
        border-radius: .5rem;
        color: #526369;
        font-size: .84rem;
        text-decoration: none;
        transition: all .15s ease;
    }
    .sticky-toc a:hover {
        background: #fff1ef;
        color: var(--cwcu-red);
        font-weight: 600;
    }
    .content-card {
        background: #fff;
        border-radius: 1rem;
        border: 1px solid #f0e3e1;
        padding: 1.75rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 18px rgba(70, 32, 30, .04);
    }
    .content-card h2 {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--cwcu-ink);
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: .65rem;
    }
    .step-num {
        display: inline-grid;
        place-items: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--cwcu-red);
        color: #fff;
        font-size: .85rem;
        font-weight: 800;
        flex: 0 0 32px;
    }
    .step-item {
        position: relative;
        padding-left: 2.8rem;
        margin-bottom: 1.8rem;
    }
    .step-item:last-child {
        margin-bottom: 0;
    }
    .step-item::before {
        content: attr(data-step);
        position: absolute;
        left: 0;
        top: 0;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #fee2e2;
        color: var(--cwcu-red);
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: .82rem;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #fecaca;
    }
    .step-item::after {
        content: '';
        position: absolute;
        left: 14px;
        top: 34px;
        bottom: -24px;
        width: 2px;
        background: #f4dcd9;
    }
    .step-item:last-child::after {
        display: none;
    }
    .step-item h3 {
        font-size: 1.05rem;
        font-weight: 750;
        margin-bottom: .3rem;
        color: var(--cwcu-ink);
    }
    .step-item p {
        font-size: .9rem;
        color: #4b5d63;
        line-height: 1.6;
        margin-bottom: .6rem;
    }
    .step-detail-box {
        background: #fff9f8;
        border-left: 3px solid var(--cwcu-red);
        padding: .75rem 1rem;
        border-radius: 0 .6rem .6rem 0;
        font-size: .86rem;
        color: #55686f;
        line-height: 1.6;
        margin-bottom: .6rem;
    }
    .step-path-badge {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        background: #f1f5f9;
        color: #475569;
        font-family: monospace;
        font-size: .8rem;
        padding: .3rem .65rem;
        border-radius: .4rem;
        border: 1px solid #e2e8f0;
    }
    .access-card {
        padding: 1rem;
        border-radius: .8rem;
        border: 1px solid #f0e3e1;
        background: #fff;
        display: flex;
        flex-direction: column;
        gap: .3rem;
        height: 100%;
    }
    .access-card h4 {
        font-size: .95rem;
        font-weight: 750;
        margin: 0;
    }
    .access-card p {
        font-size: .82rem;
        color: var(--cwcu-muted);
        margin: 0;
    }
    .access-card code {
        font-size: .76rem;
        margin-top: auto;
        color: var(--cwcu-red);
    }
    @media print {
        .tutorial-nav, .role-switcher, .sticky-toc, .btn-print, .btn-back, footer {
            display: none !important;
        }
        .tutorial-detail-hero {
            background: #fff !important;
            color: #000 !important;
            padding: 1rem 0 !important;
            border-bottom: 2px solid #ccc;
        }
        .tutorial-detail-hero h1 {
            color: #000 !important;
        }
        .content-card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            page-break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')
<header class="tutorial-nav">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a class="d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
            <img class="tutorial-logo" src="{{ asset('logo.png') }}" alt="Logo Universitas Cipta Wacana">
            <span class="tutorial-title">Universitas Cipta Wacana<small>PORTAL PENERIMAAN MAHASISWA BARU</small></span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a class="btn btn-outline-secondary rounded-pill px-3 btn-back" href="{{ route('tutorial.index') }}">
                <i class="ti ti-arrow-left me-1"></i>Semua Panduan
            </a>
            <button class="btn btn-outline-dark rounded-pill px-3 btn-print" onclick="window.print()">
                <i class="ti ti-printer me-1"></i>Cetak / PDF
            </button>
        </div>
    </div>
</header>

<section class="tutorial-detail-hero">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-20 text-white small fw-bold mb-2">
                    <span class="fs-6">{{ $tutorial['icon'] }}</span> User Manual Role
                </div>
                <h1>{{ $tutorial['role'] }}</h1>
                <p>{{ $tutorial['subtitle'] }}</p>
            </div>
            <div class="role-switcher">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle rounded-pill fw-semibold px-4 py-2" type="button" id="roleSwitchBtn" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ti ti-switch-horizontal me-1"></i> Ganti Role
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" aria-labelledby="roleSwitchBtn" style="min-width: 250px;">
                        <li><h6 class="dropdown-header text-uppercase text-muted small">Pilih Role Lain</h6></li>
                        @foreach($tutorials as $slug => $item)
                            <li>
                                <a class="dropdown-item py-2 d-flex align-items-center gap-2 {{ $slug === $currentRole ? 'active bg-danger text-white' : '' }}" href="{{ route('tutorial.show', ['role' => $slug]) }}">
                                    <span>{{ $item['icon'] }}</span>
                                    <span>{{ $item['role'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Table of Contents -->
            <div class="col-12 col-lg-3">
                <div class="sticky-toc">
                    <h4 class="h6 fw-bold text-uppercase text-muted mb-3" style="font-size: .75rem; letter-spacing: .08em;">
                        <i class="ti ti-list-details me-1"></i> Daftar Isi Panduan
                    </h4>
                    <a href="#tentang-role"><i class="ti ti-info-circle me-1 text-primary"></i> Tentang Role</a>
                    @if(!empty($tutorial['pages']))
                        <a href="#halaman-akses"><i class="ti ti-link me-1 text-success"></i> Halaman Akses</a>
                    @endif
                    @foreach($tutorial['sections'] as $sIndex => $sec)
                        <a href="#modul-{{ $sIndex + 1 }}"><i class="ti ti-circle-number-{{ $sIndex + 1 }} me-1 text-danger"></i> {{ $sec['title'] }}</a>
                    @endforeach
                    @if(!empty($tutorial['tips']))
                        <a href="#tips-catatan"><i class="ti ti-bulb me-1 text-warning"></i> Tips &amp; Catatan Penting</a>
                    @endif
                    <hr class="my-3">
                    <a href="{{ route('tutorial.index') }}" class="text-danger fw-bold">
                        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Role
                    </a>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-12 col-lg-9">
                <!-- Deskripsi Role -->
                <div class="content-card" id="tentang-role">
                    <h2><i class="ti ti-user-check text-danger"></i> Deskripsi &amp; Cakupan Tugas</h2>
                    <p class="text-secondary leading-relaxed mb-3">{{ $tutorial['description'] }}</p>

                    @if(!empty($tutorial['permissions']))
                        <div class="mt-3">
                            <span class="small fw-bold text-muted text-uppercase d-block mb-2" style="font-size: .72rem; letter-spacing: .06em;">Permission Sistem:</span>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($tutorial['permissions'] as $perm)
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5"><i class="ti ti-shield-check me-1 text-success"></i>{{ $perm }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Halaman yang Dapat Diakses -->
                @if(!empty($tutorial['pages']))
                    <div class="content-card" id="halaman-akses">
                        <h2><i class="ti ti-layout-grid text-danger"></i> Halaman &amp; Menu yang Dapat Diakses</h2>
                        <div class="row g-3">
                            @foreach($tutorial['pages'] as $pg)
                                <div class="col-12 col-sm-6 col-md-6">
                                    <div class="access-card">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="fs-5">{{ $pg['icon'] }}</span>
                                            <h4>{{ $pg['name'] }}</h4>
                                        </div>
                                        <p>{{ $pg['desc'] }}</p>
                                        <code>{{ $pg['url'] }}</code>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Modul & Langkah-langkah -->
                @foreach($tutorial['sections'] as $sIndex => $sec)
                    <div class="content-card" id="modul-{{ $sIndex + 1 }}">
                        <h2>
                            <span class="step-num">{{ $sIndex + 1 }}</span>
                            <span>{{ $sec['title'] }}</span>
                        </h2>
                        <div class="steps-list mt-3">
                            @foreach($sec['steps'] as $stepIdx => $st)
                                <div class="step-item" data-step="{{ $stepIdx + 1 }}">
                                    <h3>{{ $st['title'] }}</h3>
                                    <p>{{ $st['desc'] }}</p>
                                    @if(!empty($st['detail']))
                                        <div class="step-detail-box">
                                            {!! $st['detail'] !!}
                                        </div>
                                    @endif
                                    @if(!empty($st['path']))
                                        <div class="mt-2">
                                            <span class="step-path-badge"><i class="ti ti-map-pin"></i> {{ $st['path'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <!-- Tips & Catatan Penting -->
                @if(!empty($tutorial['tips']))
                    <div class="content-card" id="tips-catatan">
                        <h2><i class="ti ti-bulb text-warning"></i> Tips &amp; Catatan Penting</h2>
                        @foreach($tutorial['tips'] as $tip)
                            @php
                                $alertClass = match($tip['type']) {
                                    'warning' => 'alert-warning border-warning',
                                    'danger'  => 'alert-danger border-danger',
                                    'success' => 'alert-success border-success',
                                    default   => 'alert-info border-info',
                                };
                                $tipIcon = match($tip['type']) {
                                    'warning' => 'ti-alert-triangle',
                                    'danger'  => 'ti-alert-circle',
                                    'success' => 'ti-circle-check',
                                    default   => 'ti-info-circle',
                                };
                            @endphp
                            <div class="alert {{ $alertClass }} d-flex align-items-start gap-3 rounded-3 p-3 mb-3">
                                <i class="ti {{ $tipIcon }} fs-4 flex-shrink-0 mt-0.5"></i>
                                <div class="small leading-relaxed">
                                    {!! $tip['text'] !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>

<footer class="py-4 border-top bg-white text-center text-muted small">
    <div class="container">
        <p class="mb-1"><strong>Universitas (UK) Cipta Wacana</strong> — Penerimaan Mahasiswa Baru</p>
        <p class="mb-0">Dokumentasi panduan resmi untuk role <strong>{{ $tutorial['role'] }}</strong>.</p>
    </div>
</footer>
@endsection

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#d71920">
    <title>@yield('title', 'Penerimaan Mahasiswa Baru | Universitas Cipta Wacana')</title>
    <meta name="description" content="@yield('meta_description', 'Informasi Penerimaan Mahasiswa Baru Universitas Cipta Wacana. Lihat jalur dan jadwal pendaftaran, persyaratan, serta daftar secara online.')">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="@yield('canonical_url', route('home'))">
    <link rel="shortcut icon" type="image/png" href="{{ asset('logo.png') }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Universitas Cipta Wacana - PMB">
    <meta property="og:title" content="@yield('title', 'Penerimaan Mahasiswa Baru | Universitas Cipta Wacana')">
    <meta property="og:description" content="@yield('meta_description', 'Informasi Penerimaan Mahasiswa Baru Universitas Cipta Wacana. Lihat jalur dan jadwal pendaftaran, persyaratan, serta daftar secara online.')">
    <meta property="og:url" content="@yield('canonical_url', route('home'))">
    <meta property="og:image" content="{{ asset('logo.png') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', 'Penerimaan Mahasiswa Baru | Universitas Cipta Wacana')">
    <meta name="twitter:description" content="@yield('meta_description', 'Informasi Penerimaan Mahasiswa Baru Universitas Cipta Wacana. Lihat jalur dan jadwal pendaftaran, persyaratan, serta daftar secara online.')">
    <meta name="twitter:image" content="{{ asset('logo.png') }}">
    @stack('meta')
    <link rel="stylesheet" href="{{ asset('dist/assets/css/styles.css') }}">
    <style>
        .pmb-wa-float {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 1040;
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            padding: .75rem 1.15rem;
            border-radius: 999px;
            background: #16a34a;
            color: #fff !important;
            font-size: .88rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 26px rgba(22, 163, 74, .34);
            transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
        }
        .pmb-wa-float:hover {
            background: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(21, 128, 61, .4);
        }
        .pmb-wa-float i {
            font-size: 1.35rem;
            line-height: 1;
        }
        @media (max-width: 575.98px) {
            .pmb-wa-float {
                right: 14px;
                bottom: 14px;
                padding: .7rem 1rem;
                font-size: .82rem;
            }
        }
        @media print {
            .pmb-wa-float {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')
    <a class="pmb-wa-float" href="https://wa.me/6285947634535?text={{ urlencode('Halo Admin PMB Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran mahasiswa baru.') }}" target="_blank" rel="noopener" aria-label="Hubungi Admin PMB via WhatsApp">
        <i class="ti ti-brand-whatsapp" aria-hidden="true"></i>
        <span>Tanya Admin PMB</span>
    </a>
    <script src="{{ asset('dist/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>

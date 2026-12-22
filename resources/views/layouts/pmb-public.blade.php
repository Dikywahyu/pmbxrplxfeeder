<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#d71920">
    <title>@yield('title', 'PMB Universitas (UK) Cipta Wacana Malang | Pendaftaran Mahasiswa Baru')</title>
    <meta name="description" content="@yield('meta_description', 'Pendaftaran mahasiswa baru online Universitas (UK) Cipta Wacana Malang. Cek pilihan program studi, jalur seleksi, jadwal PMB, dan sistem pembayaran angsuran.')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large')">
    <link rel="canonical" href="@yield('canonical_url', route('home'))">
    <link rel="shortcut icon" type="image/png" href="{{ asset('logo.png') }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Universitas (UK) Cipta Wacana - PMB">
    <meta property="og:title" content="@yield('title', 'PMB Universitas (UK) Cipta Wacana Malang | Pendaftaran Mahasiswa Baru')">
    <meta property="og:description" content="@yield('meta_description', 'Pendaftaran mahasiswa baru online Universitas (UK) Cipta Wacana Malang. Cek pilihan program studi, jalur seleksi, jadwal PMB, dan sistem pembayaran angsuran.')">
    <meta property="og:url" content="@yield('canonical_url', route('home'))">
    <meta property="og:image" content="@yield('og_image', asset('logo.png'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'PMB Universitas (UK) Cipta Wacana Malang | Pendaftaran Mahasiswa Baru')">
    <meta name="twitter:description" content="@yield('meta_description', 'Pendaftaran mahasiswa baru online Universitas (UK) Cipta Wacana Malang. Cek pilihan program studi, jalur seleksi, jadwal PMB, dan sistem pembayaran angsuran.')">
    <meta name="twitter:image" content="@yield('og_image', asset('logo.png'))">
    @stack('meta')
    <link rel="stylesheet" href="{{ asset('dist/assets/css/styles.css') }}">
    <style>
        .pmb-wa-float-wrap {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 1050;
        }
        .pmb-wa-float {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .58rem .95rem;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 999px;
            background: #230D10;
            color: #fff !important;
            font-size: .82rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(27, 11, 13, .28);
            transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
        }
        .pmb-wa-float:hover {
            background: #4C0B10;
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(27, 11, 13, .36);
        }
        .pmb-wa-float:active {
            transform: scale(0.97);
        }
        .pmb-wa-float i {
            font-size: 1.15rem;
            line-height: 1;
            color: #22C55E;
        }
        @media (max-width: 575.98px) {
            .pmb-wa-float-wrap {
                right: 16px;
                bottom: 16px;
            }
            .pmb-wa-float {
                width: 48px;
                height: 48px;
                padding: 0;
                justify-content: center;
                border-radius: 50%;
            }
            .pmb-wa-float.dropdown-toggle::after {
                display: none;
            }
            .pmb-wa-float i {
                font-size: 1.45rem;
            }
        }
        @media print {
            .pmb-wa-float-wrap {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')
    <div class="pmb-wa-float-wrap dropup">
        <button class="pmb-wa-float dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Hubungi Admin PMB via WhatsApp">
            <i class="ti ti-brand-whatsapp" aria-hidden="true"></i>
            <span class="d-none d-sm-inline">Tanya Admin PMB</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2 mb-2" style="min-width: 230px;">
            <li><h6 class="dropdown-header small fw-bold text-uppercase" style="color:#6B7280;">Pilih Admin PMB</h6></li>
            <li>
                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2" href="https://wa.me/6288901934037?text={{ urlencode('Halo Admin PMB 1 Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran mahasiswa baru.') }}" target="_blank" rel="noopener">
                    <i class="ti ti-brand-whatsapp text-success fs-5"></i>
                    <div><div class="fw-bold small" style="color:#111827;">Admin PMB 1</div><div class="small" style="color:#4B5563;">0889-0193-4037</div></div>
                </a>
            </li>
            <li>
                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2" href="https://wa.me/6285169110532?text={{ urlencode('Halo Admin PMB 2 Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran mahasiswa baru.') }}" target="_blank" rel="noopener">
                    <i class="ti ti-brand-whatsapp text-success fs-5"></i>
                    <div><div class="fw-bold small" style="color:#111827;">Admin PMB 2</div><div class="small" style="color:#4B5563;">0851-6911-0532</div></div>
                </a>
            </li>
        </ul>
    </div>
    <script src="{{ asset('dist/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>

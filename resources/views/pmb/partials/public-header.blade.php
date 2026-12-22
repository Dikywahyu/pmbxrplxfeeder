@php($startUrl = auth()->check() ? route('pmb.index') : route('login'))
@php($isHome = request()->routeIs('home'))
<style>
    .pmb-utility {
        min-height: 34px;
        background: #F9FAFB;
        color: #4B5563;
        font-size: .78rem;
    }

    .pmb-utility a {
        color: inherit;
        text-decoration: none;
    }

    .pmb-public-nav {
        position: sticky;
        z-index: 30;
        top: 0;
        border-bottom: 1px solid rgba(226, 232, 240, .85);
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        transition: box-shadow .25s ease, background .25s ease;
    }

    .pmb-public-nav.is-scrolled {
        background: rgba(255, 255, 255, .98);
        box-shadow: 0 10px 30px rgba(15, 23, 42, .08);
    }

    .pmb-public-nav .navbar {
        min-height: 76px;
        padding: .5rem 0;
    }

    .pmb-public-logo {
        width: 52px;
        height: 52px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .pmb-public-brand {
        color: #111827;
        font-size: .98rem;
        font-weight: 800;
        line-height: 1.15;
    }

    .pmb-public-brand small {
        display: block;
        margin-top: .2rem;
        color: #6B7280;
        font-size: .64rem;
        font-weight: 600;
        letter-spacing: .08em;
    }

    .pmb-nav-links .nav-link {
        position: relative;
        color: #374151;
        font-size: .92rem;
        font-weight: 600;
        padding: .5rem .8rem;
        border-radius: .5rem;
        transition: color .2s ease, background .2s ease;
    }

    .pmb-nav-links .nav-link:hover,
    .pmb-nav-links .nav-link.active {
        color: #9E1B1F;
        background: rgba(158, 27, 31, .06);
    }

    .btn-cwcu {
        border-color: #9E1B1F;
        background: #9E1B1F;
        color: #fff;
        font-weight: 700;
        transition: transform .18s ease, background .18s ease, border-color .18s ease;
    }

    .btn-cwcu:hover {
        border-color: #7F1D1D;
        background: #7F1D1D;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-cwcu:active {
        transform: scale(0.97);
    }

    .pmb-public-nav .navbar-toggler {
        border: 1px solid #e2e8f0;
        padding: .35rem .55rem;
        border-radius: .5rem;
    }

    .pmb-public-nav .navbar-toggler:focus {
        box-shadow: 0 0 0 .15rem rgba(215, 25, 32, .2);
    }

    @media (max-width: 991.98px) {
        .pmb-public-nav .navbar {
            min-height: 64px;
            padding: .45rem 0;
        }

        .pmb-brand-link {
            min-width: 0;
            flex: 1 1 0%;
        }

        .pmb-public-logo {
            width: 34px;
            height: 34px;
        }

        .pmb-public-brand {
            font-size: .82rem;
            line-height: 1.2;
        }

        .pmb-public-brand small {
            font-size: .54rem;
        }

        .pmb-mobile-cta {
            padding: .34rem .75rem !important;
            font-size: .75rem !important;
            line-height: 1.2;
            white-space: nowrap;
        }

        .pmb-public-nav .navbar-collapse {
            margin-top: .65rem;
            padding-top: .65rem;
            border-top: 1px solid #f1f5f9;
        }

        .pmb-nav-links .nav-link {
            padding: .55rem .25rem;
            border-bottom: 1px dashed #f1f5f9;
        }

        .pmb-nav-links .nav-item:last-child .nav-link {
            border-bottom: 0;
        }
    }

    @media print {
        .pmb-utility,
        .pmb-public-nav {
            display: none !important;
        }
    }
</style>

<div class="pmb-utility d-none d-md-block">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
        <span><i class="ti ti-map-pin me-1 text-danger"></i>Jl. Karel Satsuit Tubun No. 28A, Malang</span>
        <a href="{{ $startUrl }}"><i class="ti ti-user-circle me-1"></i>{{ auth()->check() ? 'Portal Pendaftaran' : 'Masuk / Daftar' }}</a>
    </div>
</div>

<header class="pmb-public-nav" id="pmbPublicNav">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <a class="d-flex align-items-center gap-2 text-decoration-none me-2 pmb-brand-link" href="{{ route('home') }}" aria-label="Beranda PMB">
                <img class="pmb-public-logo" src="{{ asset('logo.png') }}" alt="Logo Universitas (UK) Cipta Wacana">
                <span class="pmb-public-brand">Universitas (UK)<br class="d-sm-none"> Cipta Wacana<small class="d-none d-sm-block">PENERIMAAN MAHASISWA BARU</small></span>
            </a>

            <div class="d-flex align-items-center gap-2 ms-auto d-lg-none flex-shrink-0">
                <a class="btn btn-sm btn-cwcu rounded-pill pmb-mobile-cta" href="{{ $startUrl }}">{{ auth()->check() ? 'Lanjutkan' : 'Daftar' }}</a>
                <button class="navbar-toggler flex-shrink-0" type="button" data-bs-toggle="collapse" data-bs-target="#pmbPublicNavbar" aria-controls="pmbPublicNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
                    <i class="ti ti-menu-2 fs-5" style="color: #111827;"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="pmbPublicNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 pmb-nav-links">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ $isHome ? '#tentang' : route('home').'#tentang' }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pmb.admissions') ? 'active' : '' }}" href="{{ route('pmb.admissions') }}">Jalur PMB</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ $isHome ? '#prodi' : route('home').'#prodi' }}">Program Studi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ $isHome ? '#alur' : route('home').'#alur' }}">Alur PMB</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ $isHome ? '#faq' : route('home').'#faq' }}">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-danger {{ request()->routeIs('tutorial.*', 'panduan.*') ? 'active' : '' }}" href="{{ route('tutorial.index') }}">
                            <i class="ti ti-book me-1"></i>Tutorial
                        </a>
                    </li>
                    <li class="nav-item d-none d-lg-block ms-lg-2">
                        <a class="btn btn-sm btn-cwcu rounded-pill px-3" href="{{ $startUrl }}">{{ auth()->check() ? 'Lanjutkan' : 'Daftar' }}</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>
<script>
    (() => {
        const nav = document.getElementById('pmbPublicNav');
        if (!nav) return;
        const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 16);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    })();
</script>

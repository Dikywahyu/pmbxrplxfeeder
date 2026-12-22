@php($startUrl = auth()->check() ? route('pmb.index') : route('login'))
@php($isHome = request()->routeIs('home'))
<style>
    .pmb-public-footer {
        padding: 3.75rem 0 1.75rem;
        background: #1B0B0D;
        color: #E5E7EB;
        font-size: .94rem;
        border-top: 1px solid rgba(255, 255, 255, .08);
    }

    .pmb-footer-logo {
        width: 52px;
        height: 52px;
        object-fit: contain;
        background: #fff;
        border-radius: 50%;
        padding: .25rem;
    }

    .pmb-footer-title {
        color: #FFFFFF;
        font-size: .95rem;
        font-weight: 750;
        margin-bottom: .9rem;
        letter-spacing: .02em;
    }

    .pmb-footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pmb-footer-links li {
        margin-bottom: .5rem;
    }

    .pmb-footer-links a {
        color: #D1D5DB;
        text-decoration: none;
        transition: color .18s ease, padding-left .18s ease;
    }

    .pmb-footer-links a:hover {
        color: #FBBF24;
        padding-left: 4px;
    }

    .pmb-footer-bottom {
        margin-top: 2.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid rgba(209, 213, 219, .18);
        font-size: .85rem;
        color: #9CA3AF;
    }

    @media print {
        .pmb-public-footer {
            display: none !important;
        }
    }
</style>

<footer class="pmb-public-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img class="pmb-footer-logo" src="{{ asset('logo.png') }}" alt="Logo Universitas (UK) Cipta Wacana" width="52" height="52" loading="lazy">
                    <div>
                        <div class="fw-bold text-white fs-6">Universitas (UK) Cipta Wacana</div>
                        <div class="small text-warning fw-semibold">Penerimaan Mahasiswa Baru</div>
                    </div>
                </div>
                <p class="mb-2" style="max-width: 380px; line-height: 1.7;">Portal resmi pendaftaran mahasiswa baru online, layanan informasi jalur seleksi, program studi, dan pembayaran terpadu.</p>
                <div class="small"><i class="ti ti-map-pin me-1 text-warning"></i>Jl. Karel Satsuit Tubun No. 28A, Malang</div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <h3 class="pmb-footer-title">Tautan Cepat</h3>
                <ul class="pmb-footer-links">
                    <li><a href="{{ $isHome ? '#tentang' : route('home').'#tentang' }}">Tentang PMB</a></li>
                    <li><a href="{{ route('pmb.admissions') }}">Jalur &amp; Jadwal PMB</a></li>
                    <li><a href="{{ $isHome ? '#prodi' : route('home').'#prodi' }}">Katalog Program Studi</a></li>
                    <li><a href="{{ $isHome ? '#alur' : route('home').'#alur' }}">Alur Pendaftaran</a></li>
                    <li><a href="{{ $isHome ? '#faq' : route('home').'#faq' }}">FAQ / Tanya Jawab</a></li>
                </ul>
            </div>
            <div class="col-12 col-sm-6 col-md-8 col-lg-4">
                <h3 class="pmb-footer-title">Layanan &amp; Kontak PMB</h3>
                <ul class="pmb-footer-links">
                    <li><a href="{{ $startUrl }}"><i class="ti ti-login me-1"></i>Portal Pendaftaran Mahasiswa</a></li>
                    <li><a href="{{ auth()->check() ? route('tutorial.index') : route('tutorial.show', ['role' => 'calon-mahasiswa']) }}"><i class="ti ti-book me-1"></i>Panduan Calon Mahasiswa</a></li>
                    <li><a href="https://wa.me/6288901934037" target="_blank" rel="noopener"><i class="ti ti-brand-whatsapp me-1 text-success"></i>WhatsApp Admin 1: 0889-0193-4037</a></li>
                    <li><a href="https://wa.me/6285169110532" target="_blank" rel="noopener"><i class="ti ti-brand-whatsapp me-1 text-success"></i>WhatsApp Admin 2: 0851-6911-0532</a></li>
                </ul>
            </div>
        </div>
        <div class="pmb-footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <span>&copy; {{ date('Y') }} Universitas (UK) Cipta Wacana. Seluruh hak cipta dilindungi.</span>
            <span>Portal PMB Resmi</span>
        </div>
    </div>
</footer>

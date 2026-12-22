@extends('layouts.pmb-public')

@section('title', 'PMB Universitas (UK) Cipta Wacana Malang | Pendaftaran Mahasiswa Baru')
@section('meta_description', 'Pendaftaran mahasiswa baru online Universitas (UK) Cipta Wacana Malang. Cek pilihan program studi, jalur seleksi, jadwal PMB, dan sistem pembayaran angsuran.')
@section('canonical_url', route('home'))

@php
    $faqItems = [
        [
            'q' => 'Bagaimana cara mendaftar mahasiswa baru secara online?',
            'a' => 'Klik tombol Daftar / Masuk di halaman utama, lengkapi biodata diri dan keluarga, pilih periode, jalur pendaftaran, serta program studi yang diinginkan, lalu unggah berkas persyaratan dan bukti pembayaran.',
        ],
        [
            'q' => 'Apakah biaya pendaftaran PMB dapat dicicil (diangsur)?',
            'a' => 'Ya, pembayaran dapat diangsur. Pembayaran awal minimal sebesar 50% dari total biaya pendaftaran PMB, sisanya dapat dicicil bertahap selama proses seleksi berlangsung, dan pelunasan 100% wajib diselesaikan saat dinyatakan diterima.',
        ],
        [
            'q' => 'Bagaimana jika saya sudah didaftarkan oleh tim Marketing?',
            'a' => 'Minta link klaim pribadi dari petugas Marketing Anda, buka tautan tersebut, masukkan NIK Anda untuk verifikasi, lalu tautkan ke akun Anda agar seluruh data pendaftaran otomatis muncul.',
        ],
        [
            'q' => 'Format file apa saja yang didukung untuk unggah berkas dan bukti transfer?',
            'a' => 'Unggahan dokumen persyaratan mendukung format PDF, JPG, JPEG, PNG, atau WEBP (maksimal 10 MB sesuai aturan jalur). Untuk bukti transfer mendukung PDF, JPG, JPEG, atau PNG (maksimal 5 MB).',
        ],
        [
            'q' => 'Apakah semua jalur wajib mengikuti ujian CBT?',
            'a' => 'Tidak semua jalur mewajibkan CBT. Ujian CBT hanya muncul dan wajib diikuti apabila jalur pendaftaran yang Anda pilih memiliki jadwal ujian CBT aktif.',
        ],
        [
            'q' => 'Bagaimana jika saya sudah transfer cicilan atau pelunasan, bagaimana proses verifikasinya?',
            'a' => 'Pembayaran akan diverifikasi oleh petugas keuangan/BAUK. Setelah disetujui, status tagihan otomatis diperbarui dan kwitansi resmi (KW-PMB) dapat langsung diunduh atau dicetak dari akun pendaftaran.',
        ],
        [
            'q' => 'Apakah orang tua dapat memantau status pembayaran dan berkas anaknya?',
            'a' => 'Bisa. Melalui akun pendaftaran yang sama (atau dengan pendampingan petugas/marketing), seluruh riwayat cicilan, sisa tagihan, kwitansi, dan status kelengkapan berkas dapat dipantau secara langsung.',
        ],
        [
            'q' => 'Bagaimana jika bukti transfer ditolak atau salah unggah?',
            'a' => 'Pendaftar dapat langsung mengunggah ulang bukti transfer yang benar melalui portal pembayaran selama tagihan belum berstatus lunas.',
        ],
        [
            'q' => 'Apakah saya bisa mengubah pilihan jalur atau program studi setelah mendaftar?',
            'a' => 'Pilihan jalur atau program studi masih dapat diubah selama status pendaftaran masih Draft dan belum ada proses pembayaran yang diverifikasi.',
        ],
        [
            'q' => 'Bagaimana cara mengetahui jalur pendaftaran mana saja yang sedang dibuka saat ini?',
            'a' => 'Silakan buka halaman Jalur PMB di menu atas untuk melihat seluruh jalur yang sedang dibuka maupun jadwal gelombang yang akan datang beserta tanggal tutupnya.',
        ],
        [
            'q' => 'Apakah wajib menggunakan akun Google saat mendaftar atau bisa memakai email biasa?',
            'a' => 'Pendaftaran dapat menggunakan akun Google maupun email aktif yang didaftarkan melalui portal atau tautan klaim marketing.',
        ],
        [
            'q' => 'Bagaimana jika saya lupa kata sandi atau kesulitan login?',
            'a' => 'Gunakan fitur reset kata sandi pada halaman masuk, atau hubungi Admin PMB melalui WhatsApp (0889-0193-4037 / 0851-6911-0532) untuk dibantu pengecekan akun.',
        ],
        [
            'q' => 'Apa langkah selanjutnya setelah dinyatakan Lulus / Diterima?',
            'a' => 'Pastikan seluruh tagihan biaya pendaftaran sudah lunas 100% agar status dapat ditetapkan sebagai Diterima, lalu ikuti arahan daftar ulang dan pembayaran SPP semester sesuai informasi dari panitia PMB.',
        ],
    ];
@endphp

@push('meta')
@php
$pmbStructuredData = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'CollegeOrUniversity',
            '@id' => 'https://spmb.cwcu.ac.id/#university',
            'name' => 'Universitas (UK) Cipta Wacana',
            'url' => 'https://spmb.cwcu.ac.id/',
            'logo' => asset('logo.png'),
            'description' => 'Portal Penerimaan Mahasiswa Baru (PMB) Universitas (UK) Cipta Wacana Malang untuk pendaftaran online, informasi program studi, jalur seleksi, dan pembayaran.',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Karel Satsuit Tubun No. 28A',
                'addressLocality' => 'Malang',
                'addressRegion' => 'Jawa Timur',
                'addressCountry' => 'ID',
            ],
            'sameAs' => ['https://cwcu.ac.id/'],
        ],
        [
            '@type' => 'WebSite',
            '@id' => 'https://spmb.cwcu.ac.id/#website',
            'url' => 'https://spmb.cwcu.ac.id/',
            'name' => 'PMB Universitas (UK) Cipta Wacana Malang',
            'inLanguage' => 'id-ID',
            'publisher' => ['@id' => 'https://spmb.cwcu.ac.id/#university'],
        ],
        [
            '@type' => 'FAQPage',
            '@id' => 'https://spmb.cwcu.ac.id/#faq',
            'mainEntity' => collect($faqItems)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ])->values()->all(),
        ],
    ],
];
@endphp
<script type="application/ld+json">
{!! json_encode($pmbStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --cwcu-red: #B91C1C;
        --cwcu-red-dark: #9E1B1F;
        --cwcu-red-deep: #7F1D1D;
        --cwcu-maroon-deep: #4C0B10;
        --cwcu-amber: #EAB308;
        --cwcu-warm: #FAF8F8;
        --cwcu-ink: #111827;
        --cwcu-body: #374151;
        --cwcu-secondary: #4B5563;
        --cwcu-meta: #6B7280;
        --cwcu-border: #E5E7EB;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        color: var(--cwcu-ink);
        background: #FFFFFF;
        font-size: 1rem;
        line-height: 1.65;
        overflow-x: hidden;
    }

    h1, h2, h3, h4, .font-display {
        font-family: 'Outfit', 'Inter', sans-serif;
        letter-spacing: -0.025em;
    }

    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }

    a:focus-visible,
    button:focus-visible {
        outline: 2px solid var(--cwcu-red);
        outline-offset: 3px;
    }

    .btn:active {
        transform: scale(0.97);
    }

    /* Section Surfaces & Visible Ornaments */
    .cwcu-sec {
        padding: 4.75rem 0;
        position: relative;
        overflow: hidden;
    }

    .cwcu-sec-white { background: #FFFFFF; }
    .cwcu-sec-warm { background: var(--cwcu-warm); }
    .cwcu-sec-maroon {
        background: linear-gradient(135deg, #7F1D1D 0%, #6B1115 55%, #4A0A0E 100%);
        color: #FFFFFF;
    }

    .cwcu-ornament-dots {
        position: absolute;
        width: 220px;
        height: 220px;
        background-image: radial-gradient(rgba(200, 30, 37, .22) 2px, transparent 2px);
        background-size: 18px 18px;
        pointer-events: none;
        z-index: 0;
    }

    .cwcu-ornament-dots-amber {
        background-image: radial-gradient(rgba(245, 158, 11, .28) 2px, transparent 2px);
    }

    .cwcu-mesh-warm {
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200, 30, 37, .12) 0%, rgba(245, 158, 11, .08) 45%, transparent 72%);
        pointer-events: none;
        z-index: 0;
    }

    .cwcu-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .3rem .85rem;
        border-radius: 999px;
        background: rgba(200, 30, 37, .1);
        color: var(--cwcu-red-dark);
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        margin-bottom: .75rem;
    }

    .cwcu-eyebrow-dark {
        background: rgba(245, 158, 11, .16);
        color: #FCD34D;
    }

    .cwcu-h2 {
        font-size: clamp(1.85rem, 3.2vw, 2.55rem);
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: .75rem;
    }

    .cwcu-lead {
        color: var(--cwcu-body);
        font-size: 1.04rem;
        line-height: 1.72;
    }

    /* Carousel Slider */
    .pmb-landing-carousel {
        position: relative;
        overflow: hidden;
        background: #4A0A0E;
    }

    .pmb-landing-carousel .carousel-indicators {
        bottom: 2.75rem;
        margin-bottom: 0;
    }

    .pmb-landing-carousel .pmb-slider-img {
        width: 100%;
        height: auto;
        max-height: 540px;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .pmb-landing-carousel .pmb-slider-caption {
        position: absolute;
        inset: auto 0 0 0;
        padding: 2.5rem 1.5rem 4.25rem;
        background: linear-gradient(180deg, transparent, rgba(27, 11, 13, .85));
        color: #fff;
    }

    .pmb-landing-carousel .carousel-control-prev,
    .pmb-landing-carousel .carousel-control-next {
        width: 44px;
        height: 44px;
        top: 50%;
        transform: translateY(-50%);
        margin: 0 1rem;
        border-radius: 50%;
        background: rgba(27, 11, 13, .55);
        backdrop-filter: blur(4px);
    }

    .pmb-slider-progress {
        width: 100%;
        height: 4px;
        background: rgba(127, 29, 29, .2);
        overflow: hidden;
    }

    .pmb-slider-progress-bar {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, var(--cwcu-red), var(--cwcu-amber));
        transform-origin: left center;
    }

    .pmb-slider-progress-bar.is-running {
        animation: pmbSliderProgress 5s linear forwards;
    }

    @keyframes pmbSliderProgress {
        from { width: 0%; }
        to { width: 100%; }
    }

    /* Vibrant Asymmetric Hero (fallback when no active sliders) */
    .cwcu-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(125deg, #7F1D1D 0%, #9E1B1F 48%, #C81E25 100%);
        color: #FFFFFF;
        padding: 4.5rem 0 6.5rem;
    }

    .cwcu-hero-shape-1 {
        position: absolute;
        top: -80px;
        right: -60px;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        border: 28px solid rgba(245, 158, 11, .16);
        pointer-events: none;
    }

    .cwcu-hero-shape-2 {
        position: absolute;
        bottom: -60px;
        left: 12%;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, .14), transparent 70%);
        pointer-events: none;
    }

    .cwcu-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .4rem .95rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, .35);
        border: 1px solid rgba(255, 255, 255, .25);
        color: #FEF3C7;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .cwcu-hero h1 {
        color: #FFFFFF;
        font-size: clamp(2.35rem, 4.6vw, 3.85rem);
        font-weight: 800;
        line-height: 1.07;
        margin: 1.15rem 0 1.25rem;
    }

    .cwcu-hero p {
        color: rgba(255, 255, 255, .92);
        font-size: 1.08rem;
        line-height: 1.72;
        max-width: 540px;
    }

    .cwcu-hero-card {
        position: relative;
        border-radius: 1.25rem;
        padding: 2.25rem;
        background: rgba(15, 23, 42, .34);
        border: 1px solid rgba(255, 255, 255, .22);
        backdrop-filter: blur(8px);
        box-shadow: 0 24px 48px rgba(15, 23, 42, .24);
    }

    /* Quick-Info Elevated Strip */
    .cwcu-quick-strip-wrap {
        position: relative;
        z-index: 4;
        margin-top: -2rem;
    }

    @media (max-width: 991.98px) {
        .cwcu-quick-strip-wrap {
            margin-top: 1rem;
        }
        .cwcu-hero {
            min-height: 440px;
            padding: 3rem 0 3.25rem;
        }
    }

    @media (max-width: 575.98px) {
        .cwcu-hero {
            min-height: 380px;
            padding: 2rem 0 2.5rem;
        }
        .cwcu-hero h1 {
            font-size: 1.65rem;
            line-height: 1.2;
            margin: .85rem 0 .85rem;
        }
        .cwcu-hero p {
            font-size: .95rem;
            line-height: 1.6;
        }
        .cwcu-hero-card {
            padding: 1.35rem 1.15rem;
        }
        .cwcu-hero-card img {
            width: 96px;
            height: 96px;
        }
    }

    .cwcu-quick-box {
        background: #FFFFFF;
        border-radius: 1rem;
        border: 1px solid var(--cwcu-border);
        box-shadow: 0 12px 32px rgba(15, 23, 42, .08);
        overflow: hidden;
    }

    .cwcu-quick-item {
        padding: 1.25rem 1.35rem;
        display: flex;
        align-items: center;
        gap: .9rem;
        height: 100%;
        transition: background .2s ease, transform .2s ease;
    }

    .cwcu-quick-item:hover {
        background: #FFF9F8;
    }

    .cwcu-quick-icon {
        width: 42px;
        height: 42px;
        border-radius: .75rem;
        display: grid;
        place-items: center;
        background: #FEF2F2;
        color: var(--cwcu-red);
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    @media (min-width: 992px) {
        .cwcu-quick-col:not(:last-child) {
            border-right: 1px solid var(--cwcu-border);
        }
    }

    @media (max-width: 991.98px) {
        .cwcu-quick-col:nth-child(odd) {
            border-right: 1px solid var(--cwcu-border);
        }
        .cwcu-quick-col:nth-child(-n+2) {
            border-bottom: 1px solid var(--cwcu-border);
        }
    }

    @media (max-width: 575.98px) {
        .cwcu-quick-item {
            padding: .875rem .75rem;
            gap: .6rem;
            align-items: flex-start;
        }
        .cwcu-quick-icon {
            width: 34px;
            height: 34px;
            font-size: 1.05rem;
            border-radius: .6rem;
        }
        .cwcu-quick-title {
            font-size: .82rem;
            line-height: 1.25;
        }
        .cwcu-quick-sub {
            font-size: .72rem;
            line-height: 1.35;
        }
    }

    /* Bento Visual for Tentang Kami */
    .cwcu-bento-frame {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        padding: 2.5rem 2rem;
        background: linear-gradient(145deg, #9E1B1F 0%, #6B1115 100%);
        border: 1px solid rgba(255, 255, 255, .15);
        box-shadow: 0 18px 40px rgba(127, 29, 29, .2);
        text-align: center;
        color: #FFFFFF;
    }

    .cwcu-logo-circle {
        display: inline-grid;
        place-items: center;
        border-radius: 50%;
        background: #FFFFFF;
        padding: .85rem;
        box-shadow: 0 12px 26px rgba(27, 11, 13, .28), 0 0 0 6px rgba(255, 255, 255, .18);
    }

    .cwcu-bento-badge {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .5rem .9rem;
        border-radius: .75rem;
        background: rgba(255, 255, 255, .96);
        border: 1px solid rgba(255, 255, 255, .4);
        box-shadow: 0 8px 20px rgba(27, 11, 13, .16);
        font-size: .84rem;
        font-weight: 700;
        color: var(--cwcu-ink);
        animation: cwcuFloat 6.5s ease-in-out infinite;
    }

    .cwcu-bento-badge.delay-1 { animation-delay: -2s; }
    .cwcu-bento-badge.delay-2 { animation-delay: -4s; }

    @keyframes cwcuFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    /* Deep Crimson/Maroon Section: Alur Penerimaan (Stepper Track + 5 Cards) */
    .cwcu-alur-spotlight {
        position: absolute;
        left: 50%;
        top: 52%;
        transform: translate(-50%, -50%);
        width: 780px;
        height: 420px;
        background: radial-gradient(ellipse, rgba(220, 38, 38, .28), transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    .cwcu-alur-cta {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .65rem 1.25rem;
        border-radius: .75rem;
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .25);
        color: #FFFFFF;
        font-weight: 600;
        text-decoration: none;
        backdrop-filter: blur(6px);
        transition: background .2s ease, color .2s ease, border-color .2s ease;
    }

    .cwcu-alur-cta:hover {
        background: #FFFFFF;
        color: #7F1D1D;
        border-color: #FFFFFF;
    }

    .cwcu-alur-cta i {
        transition: transform .18s ease;
    }

    .cwcu-alur-cta:hover i {
        transform: translateX(4px);
    }

    .cwcu-alur-wrap {
        position: relative;
        margin-top: 2.5rem;
    }

    .cwcu-alur-track {
        display: none;
    }

    @media (min-width: 992px) {
        .cwcu-alur-track {
            display: block;
            position: relative;
            height: 3px;
            margin: 0 9% 1.65rem;
            background: rgba(255, 255, 255, .18);
            border-radius: 999px;
            overflow: hidden;
        }

        .cwcu-alur-track-fill {
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #FBBF24 0%, #FDE68A 65%, rgba(253, 230, 138, .35) 100%);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 1s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .cwcu-alur-wrap.is-visible .cwcu-alur-track-fill {
            transform: scaleX(1);
        }
    }

    .cwcu-alur-grid {
        position: relative;
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 1.15rem;
    }

    .cwcu-alur-node {
        display: none;
    }

    @media (min-width: 992px) {
        .cwcu-alur-node {
            position: absolute;
            top: -35px;
            left: 50%;
            transform: translateX(-50%);
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #FBBF24;
            border: 3px solid #6B1115;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, .35);
            display: block;
        }
    }

    .cwcu-alur-card {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 1rem;
        padding: 1.35rem;
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .15);
        backdrop-filter: blur(6px);
        transition: transform .2s ease-out, border-color .2s ease-out, background .2s ease-out;
    }

    .cwcu-alur-card:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, .13);
        border-color: rgba(252, 211, 77, .45);
    }

    .cwcu-alur-num {
        font-family: 'Outfit', sans-serif;
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1;
        color: #FCD34D;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .cwcu-alur-icon {
        width: 38px;
        height: 38px;
        border-radius: .65rem;
        display: grid;
        place-items: center;
        background: rgba(251, 191, 36, .15);
        border: 1px solid rgba(252, 211, 77, .24);
        color: #FDE68A;
        font-size: 1.15rem;
    }

    @media (min-width: 576px) and (max-width: 991.98px) {
        .cwcu-alur-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
    }

    @media (max-width: 575.98px) {
        .cwcu-alur-grid {
            grid-template-columns: 1fr;
            gap: .875rem;
            margin-left: .25rem;
            padding-left: 1.75rem;
            border-left: 2px solid rgba(251, 191, 36, .45);
        }

        .cwcu-alur-node {
            display: block;
            position: absolute;
            left: calc(-1.75rem - 7px);
            top: 1.25rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #FBBF24;
            border: 2px solid #6B1115;
        }

        .cwcu-alur-card {
            padding: 1rem;
        }

        .cwcu-alur-num {
            font-size: 1.5rem;
            margin-bottom: .65rem;
        }
    }

    /* Program Studi Cards */
    .cwcu-prodi-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.5rem;
        border: 1px solid var(--cwcu-border);
        border-top: 3px solid transparent;
        border-radius: 1rem;
        background: #FFFFFF;
        box-shadow: 0 4px 14px rgba(15, 23, 42, .04);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .cwcu-prodi-card:hover {
        transform: translateY(-4px);
        border-top-color: var(--cwcu-red);
        box-shadow: 0 14px 30px rgba(15, 23, 42, .09);
    }

    .cwcu-prodi-icon {
        width: 44px;
        height: 44px;
        border-radius: .75rem;
        display: grid;
        place-items: center;
        background: rgba(200, 30, 37, .09);
        color: var(--cwcu-red);
        font-size: 1.3rem;
        transition: background .2s ease, color .2s ease;
    }

    .cwcu-prodi-card:hover .cwcu-prodi-icon {
        background: var(--cwcu-red);
        color: #FFFFFF;
    }

    .cwcu-prodi-btn {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        color: var(--cwcu-red-dark);
        font-weight: 700;
        font-size: .92rem;
        text-decoration: none;
        margin-top: auto;
        transition: color .18s ease;
    }

    .cwcu-prodi-btn i {
        transition: transform .18s ease;
    }

    .cwcu-prodi-card:hover .cwcu-prodi-btn i {
        transform: translateX(4px);
    }

    .cwcu-prodi-consult {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.65rem;
        border-radius: 1rem;
        background: linear-gradient(145deg, #B91C1C 0%, #7F1D1D 100%);
        color: #FFFFFF;
        box-shadow: 0 14px 30px rgba(127, 29, 29, .22);
    }

    /* 3 Feature Cards for Informasi Penting */
    .cwcu-feature-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.75rem;
        border-radius: 1rem;
        background: #FFFFFF;
        border: 1px solid var(--cwcu-border);
        box-shadow: 0 6px 18px rgba(15, 23, 42, .04);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .cwcu-feature-card:hover {
        transform: translateY(-4px);
        border-color: rgba(200, 30, 37, .4);
        box-shadow: 0 16px 32px rgba(15, 23, 42, .09);
    }

    .cwcu-feature-icon {
        width: 50px;
        height: 50px;
        border-radius: .85rem;
        display: grid;
        place-items: center;
        background: #FEF2F2;
        color: var(--cwcu-red);
        font-size: 1.45rem;
        margin-bottom: 1.15rem;
    }

    /* Panduan Pendaftaran Split Banner + Book Mockup */
    .cwcu-guide-banner {
        border-radius: 1.25rem;
        overflow: hidden;
        background: #FFFFFF;
        border: 1px solid var(--cwcu-border);
        box-shadow: 0 16px 36px rgba(15, 23, 42, .07);
    }

    .cwcu-guide-left {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #7F1D1D 0%, #9E1B1F 55%, #B91C1C 100%);
        color: #FFFFFF;
        padding: 3rem 2rem;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cwcu-book-stage {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .cwcu-book-3d {
        position: relative;
        z-index: 2;
        width: 220px;
        aspect-ratio: 3 / 4;
        display: flex;
        flex-direction: column;
        border-radius: 4px 16px 16px 4px;
        overflow: hidden;
        background: #FFFFFF;
        color: var(--cwcu-ink);
        box-shadow: 6px 6px 0 rgba(255, 255, 255, .24), 14px 18px 34px rgba(27, 11, 13, .35);
        transform: rotate(-2deg);
        transition: transform .3s ease;
    }

    .cwcu-book-3d:hover {
        transform: rotate(0deg) translateY(-4px);
    }

    .cwcu-book-spine {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 14px;
        background: linear-gradient(90deg, #5C0F13, #7F1D1D 70%, #4C0B10);
        box-shadow: inset -2px 0 4px rgba(0, 0, 0, .25);
        z-index: 2;
    }

    .cwcu-book-cover {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.35rem 1.25rem 1.15rem 1.85rem;
    }

    .cwcu-book-tags {
        display: contents;
    }

    .cwcu-book-float-tag {
        position: absolute;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .35rem .75rem;
        border-radius: 999px;
        background: #FFFFFF;
        color: var(--cwcu-ink);
        font-size: .74rem;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(27, 11, 13, .22);
        animation: cwcuFloat 6s ease-in-out infinite;
    }

    .cwcu-book-float-tag.is-top {
        top: 8px;
        right: -14px;
    }

    .cwcu-book-float-tag.is-bottom {
        bottom: -15px;
        left: -14px;
        animation-delay: -3s;
    }

    .cwcu-svg-ornament {
        position: absolute;
        pointer-events: none;
        z-index: 0;
    }

    .cwcu-shape-float {
        animation: cwcuFloat 7.5s ease-in-out infinite;
    }

    .cwcu-diag-drift {
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(135deg, transparent 0 44px, rgba(255, 255, 255, .05) 45px 46px);
        pointer-events: none;
        z-index: 0;
    }

    /* FAQ Section */
    .cwcu-faq-sticky {
        position: static;
    }

    @media (min-width: 992px) {
        .cwcu-faq-sticky {
            position: sticky;
            top: 96px;
        }
    }

    .cwcu-faq-list {
        border-top: 1px solid var(--cwcu-border);
    }

    .cwcu-faq-item {
        border-bottom: 1px solid var(--cwcu-border);
    }

    .cwcu-faq-btn {
        width: 100%;
        text-align: left;
        background: transparent;
        border: 0;
        padding: 1.2rem .5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        font-weight: 700;
        font-size: 1.03rem;
        color: var(--cwcu-ink);
        transition: color .18s ease;
    }

    .cwcu-faq-btn:hover,
    .cwcu-faq-btn[aria-expanded="true"] {
        color: var(--cwcu-red-dark);
    }

    .cwcu-faq-chevron {
        flex-shrink: 0;
        font-size: 1.15rem;
        transition: transform .22s ease;
    }

    .cwcu-faq-btn[aria-expanded="true"] .cwcu-faq-chevron {
        transform: rotate(180deg);
    }

    .cwcu-faq-body {
        padding: 0 .5rem 1.25rem;
        color: var(--cwcu-body);
        font-size: .98rem;
        line-height: 1.75;
    }

    /* Final CTA */
    .cwcu-final-cta {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #7F1D1D 0%, #9E1B1F 55%, #C81E25 100%);
        color: #FFFFFF;
        padding: 4.25rem 0;
    }

    /* Staggered Scroll Reveal */
    .cwcu-reveal {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity .55s cubic-bezier(0.23, 1, 0.32, 1), transform .55s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .cwcu-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 991.98px) {
        .pmb-landing-carousel .carousel-item {
            min-height: 440px;
            background: linear-gradient(135deg, #7F1D1D 0%, #9E1B1F 55%, #4C0B10 100%);
        }
        .pmb-landing-carousel .pmb-slider-img {
            min-height: 440px;
            height: 440px;
            object-fit: cover;
            object-position: center right;
        }
        .pmb-landing-carousel .pmb-slider-caption {
            padding: 2.25rem 1.25rem 2.75rem;
            background: linear-gradient(180deg, rgba(76, 11, 16, .12) 0%, rgba(76, 11, 16, .85) 65%, rgba(27, 11, 13, .95) 100%);
        }
        .pmb-landing-carousel .carousel-indicators {
            bottom: .85rem;
        }
        .pmb-landing-carousel .carousel-control-prev,
        .pmb-landing-carousel .carousel-control-next {
            width: 34px;
            height: 34px;
            margin: 0 .45rem;
        }
        .cwcu-sec {
            padding: 3.25rem 0;
        }
    }

    @media (max-width: 767.98px) {
        .cwcu-guide-left {
            padding: 2.5rem 1.5rem;
        }
        .cwcu-book-stage {
            flex-direction: column;
            padding: .25rem;
            gap: 1rem;
        }
        .cwcu-book-3d {
            width: 168px;
        }
        .cwcu-book-cover {
            padding: 1rem .95rem .95rem 1.45rem;
        }
        .cwcu-book-tags {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: .5rem;
        }
        .cwcu-book-float-tag {
            position: static;
            animation: none;
        }
    }

    @media (max-width: 575.98px) {
        .pmb-landing-carousel .carousel-item {
            min-height: 380px;
        }
        .pmb-landing-carousel .pmb-slider-img {
            min-height: 380px;
            height: 380px;
        }
        .cwcu-sec {
            padding: 2.75rem 0;
        }
        .cwcu-h2 {
            font-size: 1.5rem;
            line-height: 1.28;
        }
        .cwcu-lead {
            font-size: .96rem;
            line-height: 1.65;
        }
        .cwcu-bento-frame {
            padding: 1.75rem 1.25rem;
        }
        .cwcu-logo-circle {
            padding: .6rem;
        }
        .cwcu-logo-circle img {
            width: 96px;
            height: 96px;
        }
        .cwcu-bento-badge {
            font-size: .75rem;
            padding: .4rem .75rem;
        }
        .cwcu-prodi-card {
            padding: 1rem;
        }
        .cwcu-prodi-desc {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .cwcu-final-cta {
            padding: 3rem 0;
        }
        .cwcu-cta-btn {
            width: 100%;
            text-align: center;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .cwcu-bento-badge,
        .cwcu-book-float-tag,
        .cwcu-shape-float {
            animation: none !important;
        }
        .cwcu-reveal,
        .cwcu-alur-track-fill {
            transition: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>
@endpush

@section('content')
@php($startUrl = auth()->check() ? route('pmb.index') : route('login'))
@include('pmb.partials.public-header')

<main>
    @if(($sliders ?? collect())->isNotEmpty())
        <section class="pmb-landing-carousel" aria-label="Slider Informasi PMB">
            <h1 class="visually-hidden">Penerimaan Mahasiswa Baru Universitas (UK) Cipta Wacana Malang</h1>
            <div id="pmbLandingCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000" data-bs-wrap="true" data-bs-pause="false">
                @if($sliders->count() > 1)
                    <div class="carousel-indicators">
                        @foreach($sliders as $index => $slider)
                            <button type="button" data-bs-target="#pmbLandingCarousel" data-bs-slide-to="{{ $index }}" @class(['active' => $index === 0]) @if($index === 0) aria-current="true" @endif aria-label="Slide {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="carousel-inner">
                    @foreach($sliders as $index => $slider)
                        <div @class(['carousel-item', 'active' => $index === 0])>
                            @if($slider->link_url)<a href="{{ $slider->link_url }}" class="d-block">@endif
                                <img src="{{ $slider->imageUrl() }}" class="pmb-slider-img" alt="{{ $slider->title ?: 'Banner Penerimaan Mahasiswa Baru Universitas (UK) Cipta Wacana Malang' }}" @if($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                            @if($slider->link_url)</a>@endif
                            @if($slider->title || $slider->subtitle)
                                <div class="pmb-slider-caption">
                                    <div class="container">
                                        @if($slider->title)<h2 class="h3 fw-bold mb-1 text-white">{{ $slider->title }}</h2>@endif
                                        @if($slider->subtitle)<p class="mb-0 text-white-50">{{ $slider->subtitle }}</p>@endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if($sliders->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#pmbLandingCarousel" data-bs-slide="prev" aria-label="Slide sebelumnya">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#pmbLandingCarousel" data-bs-slide="next" aria-label="Slide berikutnya">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                @endif
            </div>
            @if($sliders->count() > 1)
                <div class="pmb-slider-progress" aria-hidden="true">
                    <div class="pmb-slider-progress-bar is-running" id="pmbSliderProgressBar"></div>
                </div>
            @endif
        </section>
    @else
        <section class="cwcu-hero">
            <div class="cwcu-hero-shape-1" aria-hidden="true"></div>
            <div class="cwcu-hero-shape-2" aria-hidden="true"></div>
            <div class="container position-relative" style="z-index: 1;">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-12 col-lg-7">
                        <span class="cwcu-hero-pill"><i class="ti ti-award"></i> Penerimaan Mahasiswa Baru</span>
                        <h1>Siapkan masa depan,<br>mulai dari sini.</h1>
                        <p>Jelajahi pilihan program studi Universitas (UK) Cipta Wacana Malang dan ikuti proses pendaftaran mahasiswa baru secara online yang cepat, modern, dan transparan.</p>
                        <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                            <a class="btn btn-light btn-lg fw-bold px-4 rounded-3 text-danger" href="{{ $startUrl }}">{{ auth()->check() ? 'Buka pendaftaran' : 'Daftar sekarang' }} <i class="ti ti-arrow-right ms-1"></i></a>
                            <a class="btn btn-outline-light btn-lg px-4 rounded-3" href="#alur">Lihat alur PMB</a>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="cwcu-hero-card text-center">
                            <img src="{{ asset('logo.png') }}" alt="Lambang Universitas (UK) Cipta Wacana Malang" width="144" height="144" class="mb-3">
                            <div class="fw-bold fs-5 text-white">Universitas (UK) Cipta Wacana</div>
                            <div class="small text-white text-opacity-75">Jl. Karel Satsuit Tubun No. 28A, Malang</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Elevated 4 Quick-Info Strip -->
    <section class="cwcu-quick-strip-wrap pb-4" aria-label="Keunggulan Pendaftaran">
        <div class="container">
            <div class="cwcu-quick-box">
                <div class="row g-0">
                    <div class="col-6 col-lg-3 cwcu-quick-col">
                        <div class="cwcu-quick-item">
                            <span class="cwcu-quick-icon"><i class="ti ti-device-desktop" aria-hidden="true"></i></span>
                            <div>
                                <div class="fw-bold cwcu-quick-title" style="color: var(--cwcu-ink);">Daftar 100% Online</div>
                                <div class="small cwcu-quick-sub" style="color: var(--cwcu-secondary);">Praktis dari rumah tanpa antre</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 cwcu-quick-col">
                        <div class="cwcu-quick-item">
                            <span class="cwcu-quick-icon"><i class="ti ti-percentage" aria-hidden="true"></i></span>
                            <div>
                                <div class="fw-bold cwcu-quick-title" style="color: var(--cwcu-ink);">Bisa Diangsur</div>
                                <div class="small tabular-nums cwcu-quick-sub" style="color: var(--cwcu-secondary);">Awal 50%, lunas saat diterima</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 cwcu-quick-col">
                        <div class="cwcu-quick-item">
                            <span class="cwcu-quick-icon"><i class="ti ti-receipt" aria-hidden="true"></i></span>
                            <div>
                                <div class="fw-bold cwcu-quick-title" style="color: var(--cwcu-ink);">Kwitansi Otomatis</div>
                                <div class="small cwcu-quick-sub" style="color: var(--cwcu-secondary);">Bukti pembayaran tercatat rapi</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 cwcu-quick-col">
                        <div class="cwcu-quick-item">
                            <span class="cwcu-quick-icon"><i class="ti ti-brand-whatsapp" aria-hidden="true"></i></span>
                            <div>
                                <div class="fw-bold cwcu-quick-title" style="color: var(--cwcu-ink);">Didampingi Admin</div>
                                <div class="small cwcu-quick-sub" style="color: var(--cwcu-secondary);">Konsultasi cepat via WhatsApp</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami: Bento Layered Composition + Geometric Ornaments -->
    <section class="cwcu-sec cwcu-sec-white" id="tentang">
        <div class="cwcu-ornament-dots" style="bottom: 24px; left: 24px;" aria-hidden="true"></div>
        <svg class="cwcu-svg-ornament" width="420" height="420" viewBox="0 0 420 420" fill="none" style="top: -80px; right: -80px;" aria-hidden="true">
            <circle cx="210" cy="210" r="190" stroke="#FEE2E2" stroke-width="2"/>
            <circle cx="210" cy="210" r="145" stroke="#FCA5A5" stroke-width="1.5" stroke-dasharray="8 8"/>
            <circle cx="210" cy="210" r="100" stroke="#FDE68A" stroke-width="1.5"/>
        </svg>
        <svg class="cwcu-svg-ornament cwcu-shape-float" width="24" height="24" viewBox="0 0 24 24" fill="none" style="top: 48px; left: 8%;" aria-hidden="true">
            <rect x="12" y="2" width="14" height="14" rx="2" transform="rotate(45 12 2)" stroke="#B91C1C" stroke-opacity=".35" stroke-width="2"/>
        </svg>
        <svg class="cwcu-svg-ornament cwcu-shape-float" width="20" height="20" viewBox="0 0 20 20" fill="none" style="bottom: 56px; right: 44%; animation-delay: -3s;" aria-hidden="true">
            <path d="M10 2V18M2 10H18" stroke="#F59E0B" stroke-opacity=".55" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center g-4 g-lg-5" data-reveal>
                <div class="col-12 col-lg-6">
                    <span class="cwcu-eyebrow">Tentang PMB</span>
                    <h2 class="cwcu-h2" style="color: var(--cwcu-ink);">Mulai perjalanan akademik Anda bersama Universitas (UK) Cipta Wacana</h2>
                    <p class="cwcu-lead mb-4">Portal PMB membantu calon mahasiswa dan orang tua memantau setiap tahap dalam satu tempat: melengkapi biodata, memilih periode dan jalur yang tersedia, mengirim dokumen, hingga memantau hasil seleksi.</p>
                    <ul class="list-unstyled d-grid gap-2 mb-4 fw-semibold" style="color: var(--cwcu-ink);">
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Proses pendaftaran transparan dan mudah dipantau orang tua</li>
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Fleksibilitas pembayaran angsuran (awal 50%, lunas saat diterima)</li>
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Kwitansi resmi diterbitkan otomatis untuk setiap transaksi</li>
                    </ul>
                    <a class="btn btn-cwcu btn-lg px-4 rounded-3" href="{{ $startUrl }}">Jelajahi pendaftaran <i class="ti ti-arrow-up-right ms-1"></i></a>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="cwcu-bento-frame">
                        <div class="cwcu-diag-drift" aria-hidden="true"></div>
                        <div class="cwcu-ornament-dots cwcu-ornament-dots-amber" style="width:140px;height:140px;top:-20px;right:-20px;" aria-hidden="true"></div>
                        <div class="cwcu-logo-circle mb-3 position-relative">
                            <img src="https://cwcu.ac.id/theme/assets/img/logo2.png" alt="Lambang Universitas (UK) Cipta Wacana Malang" width="136" height="136" loading="lazy">
                        </div>
                        <div class="fw-bold fs-5 mb-1 text-white position-relative">Universitas (UK) Cipta Wacana</div>
                        <div class="small mb-4 position-relative" style="color: rgba(255, 255, 255, .85);">Kampus Inovatif &amp; Terakreditasi di Kota Malang</div>
                        <div class="d-flex flex-wrap justify-content-center gap-2 position-relative">
                            <span class="cwcu-bento-badge"><i class="ti ti-map-pin text-danger"></i>Lokasi Malang</span>
                            <span class="cwcu-bento-badge delay-1"><i class="ti ti-school text-danger"></i>Program Sarjana (S1)</span>
                            <span class="cwcu-bento-badge delay-2"><i class="ti ti-clock text-danger"></i>Pendaftaran 100% Online</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Penerimaan Mahasiswa Baru: Deep Crimson/Maroon Section + Progress Track -->
    <section class="cwcu-sec cwcu-sec-maroon" id="alur">
        <div class="cwcu-alur-spotlight" aria-hidden="true"></div>
        <div class="cwcu-diag-drift" aria-hidden="true"></div>
        <div class="cwcu-ornament-dots cwcu-ornament-dots-amber" style="top: 24px; right: 24px;" aria-hidden="true"></div>
        <svg class="cwcu-svg-ornament" width="280" height="280" viewBox="0 0 280 280" fill="none" style="bottom: -90px; left: -90px;" aria-hidden="true">
            <circle cx="140" cy="140" r="125" stroke="rgba(255,255,255,.12)" stroke-width="2"/>
            <circle cx="140" cy="140" r="85" stroke="rgba(253,230,138,.18)" stroke-width="1.5" stroke-dasharray="6 6"/>
        </svg>
        <div class="container position-relative" style="z-index: 1;">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-4 mb-5" data-reveal>
                <div style="max-width: 680px;">
                    <span class="cwcu-eyebrow cwcu-eyebrow-dark">Langkah Pendaftaran</span>
                    <h2 class="cwcu-h2 text-white mb-2">Alur penerimaan mahasiswa baru</h2>
                    <p class="mb-0" style="color: rgba(255, 255, 255, .85); font-size: 1.04rem; line-height: 1.7;">Ikuti lima tahapan terstruktur dari awal hingga hasil seleksi. Ujian CBT hanya berlaku untuk jalur yang mewajibkannya.</p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ route('pmb.admissions') }}" class="cwcu-alur-cta">Cek jalur dibuka <i class="ti ti-arrow-right"></i></a>
                </div>
            </div>

            <div class="cwcu-alur-wrap" data-stepper>
                <div class="cwcu-alur-track" aria-hidden="true"><div class="cwcu-alur-track-fill"></div></div>
                <div class="cwcu-alur-grid">
                    @foreach([
                        ['01', 'Masuk atau klaim akun', 'Masuk ke portal. Jika didaftarkan marketing, klaim pendaftaran dengan NIK dan tautan yang dibagikan.', 'ti-user'],
                        ['02', 'Lengkapi biodata', 'Isi data diri, alamat domisili, dan informasi keluarga atau wali dengan benar.', 'ti-file-description'],
                        ['03', 'Pilih jalur & prodi', 'Pilih periode aktif, jalur pendaftaran yang dibuka, dan program studi pilihan Anda.', 'ti-school'],
                        ['04', 'Berkas & pembayaran', 'Unggah dokumen persyaratan dan bukti transfer (awal min. 50%) untuk diverifikasi.', 'ti-credit-card'],
                        ['05', 'Ikuti proses seleksi', 'Pantau status verifikasi, ikuti ujian CBT bila diwajibkan, dan lihat hasil seleksi.', 'ti-award'],
                    ] as $stepIdx => [$num, $title, $desc, $icon])
                        <div class="cwcu-alur-card" data-reveal data-stagger="{{ $stepIdx * 70 }}">
                            <span class="cwcu-alur-node" aria-hidden="true"></span>
                            <div class="cwcu-alur-num tabular-nums">
                                <span>{{ $num }}</span>
                                <span class="cwcu-alur-icon"><i class="ti {{ $icon }}" aria-hidden="true"></i></span>
                            </div>
                            <h3 class="h6 fw-bold text-white mb-2">{{ $title }}</h3>
                            <p class="mb-0 small" style="color: rgba(255, 255, 255, .78); line-height: 1.65;">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Program Studi -->
    <section class="cwcu-sec cwcu-sec-warm" id="prodi">
        <div class="cwcu-ornament-dots" style="top: 30px; right: 30px;" aria-hidden="true"></div>
        <svg class="cwcu-svg-ornament" width="320" height="320" viewBox="0 0 320 320" fill="none" style="bottom: -110px; left: -110px;" aria-hidden="true">
            <circle cx="160" cy="160" r="145" stroke="#FCA5A5" stroke-opacity=".45" stroke-width="2" stroke-dasharray="10 8"/>
            <circle cx="160" cy="160" r="105" stroke="#FDE68A" stroke-opacity=".7" stroke-width="2"/>
        </svg>
        <svg class="cwcu-svg-ornament cwcu-shape-float" width="22" height="22" viewBox="0 0 22 22" fill="none" style="top: 72px; left: 4%; animation-delay: -2s;" aria-hidden="true">
            <path d="M11 2V20M2 11H20" stroke="#B91C1C" stroke-opacity=".32" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
        <div class="container position-relative" style="z-index: 1;">
            <div class="mb-4" data-reveal>
                <span class="cwcu-eyebrow">Program Studi</span>
                <h2 class="cwcu-h2 mb-2" style="color: var(--cwcu-ink);">Katalog Program Studi</h2>
                <p class="cwcu-lead mb-0">Pilih program studi sesuai minat dan rencana karier Anda di Universitas (UK) Cipta Wacana Malang.</p>
            </div>

            @if(($programs ?? collect())->isNotEmpty())
                <div class="row g-3">
                    @foreach($programs as $pIdx => $program)
                        <div class="col-12 col-md-6 col-lg-4" data-reveal data-stagger="{{ ($pIdx % 6) * 65 }}">
                            <article class="cwcu-prodi-card">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="cwcu-prodi-icon"><i class="ti ti-school" aria-hidden="true"></i></span>
                                    <span class="badge rounded-pill px-3 py-2 fw-bold tabular-nums" style="background: #FEF2F2; color: var(--cwcu-red-dark);">{{ $program->jenjang }} · {{ $program->kode_prodi }}</span>
                                </div>
                                <h3 class="h5 fw-bold mb-2" style="color: var(--cwcu-ink);">{{ $program->nama_prodi }}</h3>
                                <p class="cwcu-prodi-desc mb-3 mb-sm-4" style="color: var(--cwcu-secondary); font-size: .95rem; line-height: 1.6;">Program studi jenjang {{ $program->jenjang }} {{ $program->nama_prodi }}.</p>
                                <a class="cwcu-prodi-btn" href="{{ $startUrl }}">
                                    Lihat Detail &amp; Daftar <i class="ti ti-arrow-right"></i>
                                </a>
                            </article>
                        </div>
                    @endforeach
                    @if($programs->count() % 3 !== 0)
                        <div class="col-12 col-md-6 col-lg-4" data-reveal>
                            <article class="cwcu-prodi-consult">
                                <div class="cwcu-ornament-dots cwcu-ornament-dots-amber" style="width:120px;height:120px;top:-20px;right:-20px;" aria-hidden="true"></div>
                                <div class="small text-uppercase fw-bold mb-2 position-relative" style="color: #FCD34D; letter-spacing: .08em;">Konsultasi Akademik</div>
                                <h3 class="h5 fw-bold mb-2 text-white position-relative">Bingung Memilih Prodi?</h3>
                                <p class="mb-4 position-relative" style="color: #E5E7EB; font-size: .95rem; line-height: 1.65;">Diskusikan minat, prospek karier, dan rincian biaya bersama tim Admin PMB kami lewat WhatsApp.</p>
                                <div class="d-flex flex-wrap gap-2 mt-auto position-relative">
                                    <a class="btn btn-light btn-sm px-3 fw-bold" style="color: var(--cwcu-red-dark);" href="https://wa.me/6288901934037?text={{ urlencode('Halo Admin PMB 1, saya ingin konsultasi mengenai pilihan Program Studi.') }}" target="_blank" rel="noopener">
                                        <i class="ti ti-brand-whatsapp me-1 text-success"></i>Admin 1
                                    </a>
                                    <a class="btn btn-outline-light btn-sm px-3 fw-semibold" href="https://wa.me/6285169110532?text={{ urlencode('Halo Admin PMB 2, saya ingin konsultasi mengenai pilihan Program Studi.') }}" target="_blank" rel="noopener">
                                        <i class="ti ti-brand-whatsapp me-1"></i>Admin 2
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endif
                </div>
            @else
                <div class="alert alert-light border text-center mb-0" style="color: var(--cwcu-secondary);">Daftar program studi sedang disiapkan oleh Admin PMB.</div>
            @endif
        </div>
    </section>

    <!-- Informasi Penting dalam 1 Portal: 3 Interactive Feature Cards -->
    <section class="cwcu-sec cwcu-sec-white">
        <svg class="cwcu-svg-ornament" width="280" height="280" viewBox="0 0 280 280" fill="none" style="top: -90px; right: -90px;" aria-hidden="true">
            <circle cx="140" cy="140" r="120" stroke="#FEE2E2" stroke-width="2"/>
            <circle cx="140" cy="140" r="80" stroke="#FCA5A5" stroke-opacity=".55" stroke-width="1.5" stroke-dasharray="6 6"/>
        </svg>
        <div class="container position-relative" style="z-index: 1;">
            <div class="mb-4" data-reveal>
                <span class="cwcu-eyebrow">Layanan PMB</span>
                <h2 class="cwcu-h2 mb-2" style="color: var(--cwcu-ink);">Informasi penting dalam satu portal</h2>
                <p class="cwcu-lead mb-0">Akses cepat kebutuhan utama calon mahasiswa dan orang tua selama proses penerimaan.</p>
            </div>
            <div class="row g-4">
                <div class="col-12 col-md-4" data-reveal data-stagger="0">
                    <article class="cwcu-feature-card">
                        <span class="cwcu-feature-icon"><i class="ti ti-file-description" aria-hidden="true"></i></span>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--cwcu-ink);">Persyaratan berkas</h3>
                        <p class="mb-4" style="color: var(--cwcu-secondary); font-size: .96rem; line-height: 1.65;">Periksa daftar dokumen yang wajib diunggah dan pantau status verifikasinya secara langsung.</p>
                        <a href="{{ route('pmb.admissions') }}" class="cwcu-prodi-btn">Lihat detail <i class="ti ti-arrow-right"></i></a>
                    </article>
                </div>
                <div class="col-12 col-md-4" data-reveal data-stagger="75">
                    <article class="cwcu-feature-card">
                        <span class="cwcu-feature-icon"><i class="ti ti-credit-card" aria-hidden="true"></i></span>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--cwcu-ink);">Pembayaran &amp; Angsuran</h3>
                        <p class="mb-4" style="color: var(--cwcu-secondary); font-size: .96rem; line-height: 1.65;">Unggah bukti transfer awal (min. 50%) atau cicilan lanjutan dan dapatkan kwitansi otomatis.</p>
                        <a href="{{ $startUrl }}" class="cwcu-prodi-btn">Buka portal <i class="ti ti-arrow-right"></i></a>
                    </article>
                </div>
                <div class="col-12 col-md-4" data-reveal data-stagger="150">
                    <article class="cwcu-feature-card">
                        <span class="cwcu-feature-icon"><i class="ti ti-bell-ringing" aria-hidden="true"></i></span>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--cwcu-ink);">Jadwal &amp; Status Seleksi</h3>
                        <p class="mb-4" style="color: var(--cwcu-secondary); font-size: .96rem; line-height: 1.65;">Pantau jadwal jalur yang dibuka, jadwal ujian CBT, dan pengumuman hasil kelulusan.</p>
                        <a href="{{ route('pmb.admissions') }}" class="cwcu-prodi-btn">Cek jadwal <i class="ti ti-arrow-right"></i></a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Panduan Pendaftaran: Split Feature Banner + Book Mockup -->
    <section class="cwcu-sec cwcu-sec-warm" id="tutorial">
        <div class="container" data-reveal>
            @guest
                <div class="cwcu-guide-banner mx-auto" style="max-width: 980px;">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-12 col-lg-5">
                            <div class="cwcu-guide-left">
                                <div class="cwcu-diag-drift" aria-hidden="true"></div>
                                <div class="cwcu-ornament-dots cwcu-ornament-dots-amber" style="width:140px;height:140px;top:-20px;left:-20px;" aria-hidden="true"></div>
                                <svg class="cwcu-svg-ornament" width="320" height="320" viewBox="0 0 320 320" fill="none" style="top: 50%; left: 50%; transform: translate(-50%, -50%);" aria-hidden="true">
                                    <circle cx="160" cy="160" r="145" stroke="rgba(255,255,255,.14)" stroke-width="1.5"/>
                                    <circle cx="160" cy="160" r="110" stroke="rgba(253,230,138,.22)" stroke-width="1.5" stroke-dasharray="6 6"/>
                                </svg>
                                <div class="cwcu-book-stage">
                                    <div class="cwcu-book-3d">
                                        <div class="cwcu-book-spine" aria-hidden="true"></div>
                                        <div class="cwcu-book-cover">
                                            <div class="d-flex align-items-center justify-content-between pb-2 mb-3" style="border-bottom: 2px solid #EAB308;">
                                                <img src="{{ asset('logo.png') }}" alt="Logo Universitas (UK) Cipta Wacana" width="40" height="40" loading="lazy" class="rounded-circle bg-white p-1 border">
                                                <span class="badge rounded-pill px-2 py-1 fw-bold tabular-nums" style="background: #FEF2F2; color: #9E1B1F;">{{ date('Y') }}</span>
                                            </div>
                                            <div class="small text-uppercase fw-bold mb-1" style="color: #B91C1C; letter-spacing: .08em; font-size: .68rem;">User Manual Resmi</div>
                                            <div class="h5 fw-bold mb-1" style="color: var(--cwcu-ink); line-height: 1.2;">Buku Panduan PMB</div>
                                            <div class="small mb-3" style="color: var(--cwcu-secondary); font-size: .8rem;">Universitas (UK) Cipta Wacana</div>
                                            <div class="mt-auto pt-2 border-top d-flex align-items-center gap-1" style="border-color: #E5E7EB !important; font-size: .7rem; color: var(--cwcu-meta); font-weight: 600;">
                                                <i class="ti ti-file-text text-danger"></i>
                                                <span>Edisi Resmi • Program Sarjana (S1)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cwcu-book-tags">
                                        <span class="cwcu-book-float-tag is-top"><i class="ti ti-file-text text-danger"></i>Format PDF</span>
                                        <span class="cwcu-book-float-tag is-bottom"><i class="ti ti-download text-danger"></i>Gratis Unduh</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-7 p-4 p-lg-5 d-flex flex-column justify-content-center">
                            <span class="cwcu-eyebrow align-self-start">Panduan Pendaftaran</span>
                            <h2 class="h3 fw-bold mb-3" style="color: var(--cwcu-ink);">Panduan Lengkap Calon Mahasiswa</h2>
                            <ul class="list-unstyled d-grid gap-2 mb-4" style="color: var(--cwcu-body); font-size: .97rem;">
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara membuat akun &amp; melengkapi biodata pendaftar</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara memilih periode, jalur seleksi, &amp; program studi</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Ketentuan unggah berkas, cicilan 50%, &amp; cetak kwitansi</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara mengikuti ujian CBT online (jika jalur mewajibkan)</li>
                            </ul>
                            <div>
                                <a href="{{ route('tutorial.show', ['role' => 'calon-mahasiswa']) }}" class="btn btn-cwcu btn-lg px-4 rounded-3">
                                    <i class="ti ti-book me-1"></i> Buka &amp; Unduh Panduan <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-4">
                    <span class="cwcu-eyebrow">Panduan &amp; Tutorial</span>
                    <h2 class="cwcu-h2 mb-2" style="color: var(--cwcu-ink);">Petunjuk Penggunaan Berdasarkan Peran</h2>
                    <p class="cwcu-lead mb-0">Panduan langkah demi langkah menjalankan sistem PMB untuk masing-masing peran pengguna.</p>
                </div>
                <div class="row g-3">
                    @foreach([
                        ['calon-mahasiswa', 'Calon Mahasiswa', 'Biodata, pilih jalur, upload berkas & CBT', 'ti-user'],
                        ['marketing-pmb', 'Marketing PMB', 'Tautan referral, input calon & klaim akun', 'ti-speakerphone'],
                        ['petugas-pendaftaran', 'Petugas Pendaftaran', 'Kelola data pendaftar & pemeringkatan desil', 'ti-user-check'],
                        ['verifikator-berkas', 'Verifikator Berkas', 'Pemeriksaan dokumen & validasi kelengkapan', 'ti-file-check'],
                        ['petugas-keuangan', 'Petugas Keuangan', 'Verifikasi bukti bayar pendaftaran & SPP', 'ti-wallet'],
                        ['pengelola-cbt', 'Pengelola CBT', 'Bank soal, paket ujian & penilaian otomatis/esai', 'ti-device-laptop'],
                        ['admin-pmb', 'Admin PMB', 'Pengaturan periode, jalur, prodi & syarat', 'ti-settings'],
                        ['pimpinan-pmb', 'Pimpinan PMB', 'Monitoring statistik, konversi & laporan', 'ti-chart-dots'],
                        ['super-admin', 'Super Admin', 'Role user, pindah marketing & kendali penuh', 'ti-shield-lock'],
                    ] as [$slug, $roleName, $roleDesc, $roleIcon])
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ route('tutorial.show', ['role' => $slug]) }}" class="text-decoration-none">
                                <article class="cwcu-prodi-card p-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="cwcu-prodi-icon"><i class="ti {{ $roleIcon }}" aria-hidden="true"></i></span>
                                        <div>
                                            <h3 class="h6 mb-1 fw-bold" style="color: var(--cwcu-ink);">{{ $roleName }}</h3>
                                            <p class="small mb-0" style="color: var(--cwcu-secondary);">{{ $roleDesc }}</p>
                                        </div>
                                    </div>
                                </article>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('tutorial.index') }}" class="btn btn-outline-dark rounded-3 px-4 py-2 fw-semibold">
                        <i class="ti ti-layout-grid me-1"></i> Buka Halaman Pusat Panduan Lengkap
                    </a>
                </div>
            @endguest
        </div>
    </section>

    <!-- FAQ: 2-Column Sticky Intro + Top 6 Divide-Y Accordion -->
    <section class="cwcu-sec cwcu-sec-white" id="faq">
        <div class="cwcu-ornament-dots" style="top: 24px; right: 24px;" aria-hidden="true"></div>
        <svg class="cwcu-svg-ornament" width="320" height="320" viewBox="0 0 320 320" fill="none" style="bottom: -110px; left: -110px;" aria-hidden="true">
            <circle cx="160" cy="160" r="145" stroke="#FEE2E2" stroke-width="2"/>
            <circle cx="160" cy="160" r="105" stroke="#FCA5A5" stroke-opacity=".5" stroke-width="1.5" stroke-dasharray="6 6"/>
        </svg>
        <div class="container position-relative" style="z-index: 1;" data-reveal>
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-12 col-lg-5 cwcu-faq-sticky order-2 order-lg-1">
                    <div class="d-none d-lg-block">
                        <span class="cwcu-eyebrow">Tanya Jawab</span>
                        <h2 class="cwcu-h2" style="color: var(--cwcu-ink);">Pertanyaan yang Sering Diajukan</h2>
                        <p class="cwcu-lead mb-4">Jawaban cepat seputar pendaftaran online, pembayaran angsuran 50%, berkas, dan seleksi.</p>
                    </div>
                    <div class="rounded-4 p-4" style="background: linear-gradient(145deg, #7F1D1D 0%, #5C1115 100%); color: #FFFFFF;">
                        <h3 class="h5 fw-bold text-white mb-1">Masih punya pertanyaan?</h3>
                        <p class="small mb-3" style="color: rgba(255, 255, 255, .88);">Tim Admin PMB siap membantu calon mahasiswa dan orang tua secara langsung via WhatsApp.</p>
                        <div class="d-grid gap-2">
                            <a class="btn btn-light btn-sm rounded-3 fw-bold" style="color: var(--cwcu-red-dark);" href="https://wa.me/6288901934037?text={{ urlencode('Halo Admin PMB 1 Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran.') }}" target="_blank" rel="noopener">
                                <i class="ti ti-brand-whatsapp me-1 text-success"></i> Admin 1 (0889-0193-4037)
                            </a>
                            <a class="btn btn-outline-light btn-sm rounded-3 fw-semibold" href="https://wa.me/6285169110532?text={{ urlencode('Halo Admin PMB 2 Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran.') }}" target="_blank" rel="noopener">
                                <i class="ti ti-brand-whatsapp me-1"></i> Admin 2 (0851-6911-0532)
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-7 order-1 order-lg-2">
                    <div class="d-lg-none mb-3">
                        <span class="cwcu-eyebrow">Tanya Jawab</span>
                        <h2 class="cwcu-h2" style="color: var(--cwcu-ink);">Pertanyaan yang Sering Diajukan</h2>
                        <p class="cwcu-lead mb-0">Jawaban cepat seputar pendaftaran online, pembayaran angsuran 50%, berkas, dan seleksi.</p>
                    </div>
                    <div class="cwcu-faq-list" id="pmbFaqAccordion">
                        @foreach($faqItems as $idx => $faq)
                            <div class="cwcu-faq-item {{ $idx >= 6 ? 'd-none' : '' }}" data-faq-extra="{{ $idx >= 6 ? 'true' : 'false' }}">
                                <h3 class="m-0">
                                    <button class="cwcu-faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#pmbFaqCollapse{{ $idx }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}" aria-controls="pmbFaqCollapse{{ $idx }}">
                                        <span>{{ $faq['q'] }}</span>
                                        <i class="ti ti-chevron-down cwcu-faq-chevron" aria-hidden="true"></i>
                                    </button>
                                </h3>
                                <div id="pmbFaqCollapse{{ $idx }}" class="collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#pmbFaqAccordion">
                                    <div class="cwcu-faq-body">
                                        {{ $faq['a'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(count($faqItems) > 6)
                        <div class="mt-3">
                            <button type="button" class="btn btn-outline-dark btn-sm rounded-3 fw-semibold px-3 py-2" id="pmbShowAllFaqBtn" aria-expanded="false">
                                Lihat semua pertanyaan ({{ count($faqItems) - 6 }} lainnya) <i class="ti ti-chevron-down ms-1"></i>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Full-Width Final CTA -->
    <section class="cwcu-final-cta">
        <div class="cwcu-diag-drift" aria-hidden="true"></div>
        <svg class="cwcu-svg-ornament" width="340" height="340" viewBox="0 0 340 340" fill="none" style="top: -120px; right: -80px;" aria-hidden="true">
            <circle cx="170" cy="170" r="155" stroke="rgba(255,255,255,.15)" stroke-width="2"/>
            <circle cx="170" cy="170" r="115" stroke="rgba(253,230,138,.25)" stroke-width="1.5" stroke-dasharray="8 8"/>
        </svg>
        <svg class="cwcu-svg-ornament" width="260" height="260" viewBox="0 0 260 260" fill="none" style="bottom: -100px; left: -70px;" aria-hidden="true">
            <circle cx="130" cy="130" r="115" stroke="rgba(255,255,255,.12)" stroke-width="2"/>
            <circle cx="130" cy="130" r="80" stroke="rgba(253,230,138,.18)" stroke-width="1.5"/>
        </svg>
        <div class="container position-relative" style="z-index: 1;" data-reveal>
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                <div>
                    <h2 class="cwcu-h2 text-white mb-2">Siap memulai langkah Anda?</h2>
                    <p class="mb-0" style="color: rgba(255, 255, 255, .92); font-size: 1.06rem;">Masuk ke portal dan lihat informasi penerimaan yang sedang dibuka.</p>
                </div>
                <a class="btn btn-light btn-lg rounded-3 fw-bold flex-shrink-0 px-4 text-danger cwcu-cta-btn" href="{{ $startUrl }}">{{ auth()->check() ? 'Lanjutkan pendaftaran' : 'Masuk / Daftar' }} <i class="ti ti-arrow-up-right ms-1"></i></a>
            </div>
        </div>
    </section>
</main>

@include('pmb.partials.public-footer')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const revealItems = document.querySelectorAll('[data-reveal], [data-stepper]');
        if (revealItems.length) {
            revealItems.forEach((el) => {
                if (el.hasAttribute('data-reveal')) el.classList.add('cwcu-reveal');
                const delay = Number(el.dataset.stagger || 0);
                if (delay > 0) el.style.transitionDelay = `${delay}ms`;
            });
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });
                revealItems.forEach((el) => observer.observe(el));
            } else {
                revealItems.forEach((el) => el.classList.add('is-visible'));
            }
        }

        const showAllFaqBtn = document.getElementById('pmbShowAllFaqBtn');
        if (showAllFaqBtn) {
            showAllFaqBtn.addEventListener('click', () => {
                const expanded = showAllFaqBtn.getAttribute('aria-expanded') === 'true';
                document.querySelectorAll('[data-faq-extra="true"]').forEach((item) => {
                    item.classList.toggle('d-none', expanded);
                });
                showAllFaqBtn.setAttribute('aria-expanded', String(!expanded));
                showAllFaqBtn.innerHTML = expanded
                    ? 'Lihat semua pertanyaan ({{ count($faqItems) - 6 }} lainnya) <i class="ti ti-chevron-down ms-1"></i>'
                    : 'Tampilkan lebih sedikit <i class="ti ti-chevron-up ms-1"></i>';
            });
        }

        const carouselEl = document.getElementById('pmbLandingCarousel');
        const progressBar = document.getElementById('pmbSliderProgressBar');
        if (carouselEl && progressBar && window.bootstrap?.Carousel) {
            const restartProgress = () => {
                progressBar.classList.remove('is-running');
                void progressBar.offsetWidth;
                progressBar.classList.add('is-running');
            };
            const carousel = window.bootstrap.Carousel.getOrCreateInstance(carouselEl, {
                interval: 5000,
                wrap: true,
                pause: false,
                ride: 'carousel',
            });
            carousel.cycle();
            restartProgress();
            carouselEl.addEventListener('slide.bs.carousel', restartProgress);
        }
    });
</script>
@endpush

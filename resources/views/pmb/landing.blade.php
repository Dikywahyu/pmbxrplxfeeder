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
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --cwcu-crimson: #9E1B1F;
        --cwcu-crimson-hover: #B42318;
        --cwcu-crimson-deep: #7F1D1D;
        --cwcu-navy: #0F172A;
        --cwcu-navy-soft: #132033;
        --cwcu-warm: #F8F7F4;
        --cwcu-border: #E5E7EB;
        --cwcu-ink: #111827;
        --cwcu-body: #374151;
        --cwcu-secondary: #4B5563;
        --cwcu-meta: #6B7280;
    }

    body {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        color: var(--cwcu-ink);
        background: #FFFFFF;
        font-size: 1rem;
        line-height: 1.65;
        overflow-x: hidden;
    }

    .font-editorial {
        font-family: 'Fraunces', Georgia, serif;
        letter-spacing: -0.02em;
    }

    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }

    a:focus-visible,
    button:focus-visible {
        outline: 2px solid var(--cwcu-crimson);
        outline-offset: 3px;
    }

    .btn:active {
        transform: scale(0.97);
    }

    /* Section Backgrounds & Architectural Textures */
    .cwcu-sec {
        padding: 4.5rem 0;
        position: relative;
        overflow: hidden;
    }

    .cwcu-sec-white {
        background: #FFFFFF;
    }

    .cwcu-sec-warm {
        background: var(--cwcu-warm);
    }

    .cwcu-bg-grid {
        background-image:
            linear-gradient(to right, rgba(15, 23, 42, .035) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(15, 23, 42, .035) 1px, transparent 1px);
        background-size: 36px 36px;
    }

    .cwcu-bg-dots {
        background-image: radial-gradient(rgba(15, 23, 42, .055) 1px, transparent 1px);
        background-size: 24px 24px;
    }

    /* Typography Helpers */
    .cwcu-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--cwcu-crimson);
        margin-bottom: .65rem;
    }

    .cwcu-eyebrow-line {
        width: 22px;
        height: 2px;
        background: var(--cwcu-crimson);
        display: inline-block;
    }

    .cwcu-h2 {
        color: var(--cwcu-ink);
        font-size: clamp(1.75rem, 3vw, 2.45rem);
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: .75rem;
    }

    .cwcu-lead {
        color: var(--cwcu-body);
        font-size: 1.03rem;
        line-height: 1.7;
    }

    /* Carousel Slider (when active in DB) */
    .pmb-landing-carousel {
        position: relative;
        overflow: hidden;
        background: var(--cwcu-navy);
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
        padding: 2.5rem 1.5rem 2.25rem;
        background: linear-gradient(180deg, transparent, rgba(15, 23, 42, .82));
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
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(4px);
    }

    .pmb-slider-progress {
        width: 100%;
        height: 4px;
        background: rgba(15, 23, 42, .16);
        overflow: hidden;
    }

    .pmb-slider-progress-bar {
        width: 0%;
        height: 100%;
        background: var(--cwcu-crimson);
        transform-origin: left center;
    }

    .pmb-slider-progress-bar.is-running {
        animation: pmbSliderProgress 5s linear forwards;
    }

    @keyframes pmbSliderProgress {
        from { width: 0%; }
        to { width: 100%; }
    }

    /* Asymmetric Editorial Hero (when no active sliders) */
    .cwcu-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(125deg, #7F1D1D 0%, #9E1B1F 56%, #B42318 100%);
        color: #FFFFFF;
        padding: 4.5rem 0 4.75rem;
    }

    .cwcu-hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, .05) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, .05) 1px, transparent 1px);
        background-size: 44px 44px;
        pointer-events: none;
    }

    .cwcu-hero-diagonal {
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(135deg, transparent 0 48px, rgba(255, 255, 255, .035) 49px 50px);
        pointer-events: none;
    }

    .cwcu-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .35rem .9rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .24);
        color: #FFFFFF;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .cwcu-hero-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #FDE047;
        box-shadow: 0 0 0 4px rgba(253, 224, 71, .25);
    }

    .cwcu-hero h1 {
        color: #FFFFFF;
        font-size: clamp(2.25rem, 4.4vw, 3.65rem);
        font-weight: 700;
        line-height: 1.08;
        margin: 1.15rem 0 1.25rem;
    }

    .cwcu-hero-underline {
        position: relative;
        display: inline-block;
    }

    .cwcu-hero-underline svg {
        position: absolute;
        left: 0;
        bottom: -8px;
        width: 100%;
        height: 10px;
        pointer-events: none;
    }

    .cwcu-hero p {
        color: rgba(255, 255, 255, .9);
        font-size: 1.06rem;
        line-height: 1.7;
        max-width: 540px;
    }

    .cwcu-hero-frame {
        position: relative;
        border-radius: 12px;
        padding: 2rem;
        background: rgba(15, 23, 42, .24);
        border: 1px solid rgba(255, 255, 255, .2);
        backdrop-filter: blur(6px);
    }

    .cwcu-corner-svg {
        position: absolute;
        width: 22px;
        height: 22px;
        color: rgba(255, 255, 255, .55);
        pointer-events: none;
    }

    .cwcu-corner-tl { top: 10px; left: 10px; }
    .cwcu-corner-br { bottom: 10px; right: 10px; transform: rotate(180deg); }

    .cwcu-hero-drift {
        animation: cwcuDrift 7s ease-in-out infinite;
    }

    @keyframes cwcuDrift {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    /* Hero Staggered Entrance */
    .cwcu-hero-anim {
        opacity: 0;
        transform: translateY(14px);
        animation: cwcuHeroIn .65s cubic-bezier(0.23, 1, 0.32, 1) forwards;
    }
    .cwcu-hero-anim-2 { animation-delay: .09s; }
    .cwcu-hero-anim-3 { animation-delay: .18s; }
    .cwcu-hero-anim-4 { animation-delay: .27s; }

    .cwcu-hero-media-anim {
        opacity: 0;
        transform: scale(1.04);
        animation: cwcuMediaIn .75s cubic-bezier(0.23, 1, 0.32, 1) .12s forwards;
    }

    @keyframes cwcuHeroIn {
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes cwcuMediaIn {
        to { opacity: 1; transform: scale(1); }
    }

    /* 4 Quick-Info Strip with Vertical Dividers */
    .cwcu-quick-strip {
        background: #FFFFFF;
        border-bottom: 1px solid var(--cwcu-border);
    }

    .cwcu-quick-item {
        padding: 1.35rem 1.25rem;
        display: flex;
        align-items: flex-start;
        gap: .9rem;
        height: 100%;
    }

    .cwcu-quick-icon {
        color: var(--cwcu-crimson);
        font-size: 1.4rem;
        line-height: 1;
        margin-top: .15rem;
        flex-shrink: 0;
    }

    @media (min-width: 992px) {
        .cwcu-quick-col:not(:last-child) {
            border-right: 1px solid var(--cwcu-border);
        }
    }

    @media (max-width: 991.98px) {
        .cwcu-quick-col:not(:last-child) {
            border-bottom: 1px solid var(--cwcu-border);
        }
    }

    /* Editorial Tentang Kami */
    .cwcu-about-visual {
        position: relative;
        border: 1px solid var(--cwcu-border);
        border-radius: 12px;
        background: #FFFFFF;
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .cwcu-about-visual .cwcu-corner-svg {
        color: var(--cwcu-crimson);
        opacity: .45;
    }

    /* 5-Step Horizontal Timeline directly on section surface */
    .cwcu-stepper {
        position: relative;
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 1.5rem;
        list-style: none;
        padding: 0;
        margin: 2.5rem 0 0;
    }

    .cwcu-stepper-track {
        position: absolute;
        top: 22px;
        left: 10%;
        right: 10%;
        height: 2px;
        background: var(--cwcu-border);
        z-index: 0;
        overflow: hidden;
    }

    .cwcu-stepper-fill {
        width: 100%;
        height: 100%;
        background: var(--cwcu-crimson);
        transform: scaleX(0);
        transform-origin: left center;
        transition: transform .9s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .cwcu-stepper.is-visible .cwcu-stepper-fill {
        transform: scaleX(1);
    }

    .cwcu-step {
        position: relative;
        z-index: 1;
        text-align: left;
    }

    .cwcu-step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #FFFFFF;
        border: 1.5px solid var(--cwcu-crimson);
        color: var(--cwcu-crimson);
        font-weight: 800;
        font-size: .95rem;
        margin-bottom: 1rem;
        transition: background .2s ease, color .2s ease;
    }

    .cwcu-step:hover .cwcu-step-num {
        background: var(--cwcu-crimson);
        color: #FFFFFF;
    }

    @media (max-width: 991.98px) {
        .cwcu-stepper {
            grid-template-columns: 1fr;
            gap: 1.25rem;
            padding-left: 1.5rem;
            border-left: 2px solid var(--cwcu-border);
        }

        .cwcu-stepper-track {
            display: none;
        }

        .cwcu-step-num {
            position: absolute;
            left: calc(-1.5rem - 19px);
            top: 0;
            width: 36px;
            height: 36px;
            font-size: .85rem;
        }

        .cwcu-step {
            padding-left: .5rem;
        }
    }

    /* Clean Bordered Prodi Cards (No Pastel Circles) */
    .cwcu-prodi-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.5rem;
        border: 1px solid var(--cwcu-border);
        border-radius: 10px;
        background: #FFFFFF;
        transition: border-color .18s ease, transform .18s ease;
    }

    .cwcu-prodi-card:hover {
        border-color: var(--cwcu-crimson);
        transform: translateY(-2px);
    }

    .cwcu-prodi-link {
        color: var(--cwcu-crimson);
        font-weight: 700;
        font-size: .92rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        margin-top: auto;
    }

    .cwcu-prodi-link i {
        transition: transform .16s ease;
    }

    .cwcu-prodi-card:hover .cwcu-prodi-link i,
    .cwcu-info-col:hover .cwcu-prodi-link i {
        transform: translateX(4px);
    }

    .cwcu-prodi-consult {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.5rem;
        border-radius: 10px;
        background: var(--cwcu-navy);
        color: #FFFFFF;
        border: 1px solid var(--cwcu-navy-soft);
    }

    /* 3 Editorial Columns for Informasi Penting */
    .cwcu-info-col {
        padding: 1rem 1.5rem;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    @media (min-width: 768px) {
        .cwcu-info-wrap:not(:last-child) {
            border-right: 1px solid var(--cwcu-border);
        }
    }

    @media (max-width: 767.98px) {
        .cwcu-info-wrap:not(:last-child) {
            border-bottom: 1px solid var(--cwcu-border);
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .cwcu-info-col {
            padding: 0;
        }
    }

    /* Sharp Split Feature Banner for Panduan */
    .cwcu-guide-banner {
        border: 1px solid var(--cwcu-border);
        border-radius: 12px;
        overflow: hidden;
        background: #FFFFFF;
    }

    .cwcu-guide-left {
        position: relative;
        overflow: hidden;
        background: var(--cwcu-crimson);
        color: #FFFFFF;
        padding: 2.5rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .cwcu-guide-left::before {
        position: absolute;
        inset: 0;
        content: '';
        background: repeating-linear-gradient(135deg, transparent 0 32px, rgba(255, 255, 255, .04) 33px 34px);
        pointer-events: none;
    }

    .cwcu-watermark {
        position: absolute;
        right: -24px;
        bottom: -24px;
        width: 180px;
        height: 180px;
        opacity: .05;
        filter: grayscale(1) brightness(0) invert(1);
        pointer-events: none;
    }

    /* Clean Divide-Y FAQ Accordion */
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
        color: var(--cwcu-crimson);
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

    .cwcu-faq-sticky {
        position: static;
    }

    @media (min-width: 992px) {
        .cwcu-faq-sticky {
            position: sticky;
            top: 96px;
        }
    }

    /* Full-Width Final CTA */
    .cwcu-final-cta {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #7F1D1D 0%, #9E1B1F 100%);
        color: #FFFFFF;
        padding: 4rem 0;
    }

    /* Scroll Reveal */
    .cwcu-reveal {
        opacity: 0;
        transform: translateY(14px);
        transition: opacity .55s cubic-bezier(0.23, 1, 0.32, 1), transform .55s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .cwcu-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 991.98px) {
        .pmb-landing-carousel .pmb-slider-img {
            height: auto;
            max-height: none;
            object-fit: contain;
        }
        .pmb-landing-carousel .carousel-control-prev,
        .pmb-landing-carousel .carousel-control-next {
            width: 32px;
            height: 32px;
            margin: 0 .4rem;
        }
        .cwcu-sec {
            padding: 3.25rem 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .cwcu-hero-anim,
        .cwcu-hero-media-anim,
        .cwcu-hero-drift {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
        .cwcu-reveal,
        .cwcu-stepper-fill {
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
            <div class="cwcu-hero-grid" aria-hidden="true"></div>
            <div class="cwcu-hero-diagonal" aria-hidden="true"></div>
            <div class="container position-relative" style="z-index: 1;">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-12 col-lg-7">
                        <span class="cwcu-hero-pill cwcu-hero-anim">
                            <span class="cwcu-hero-dot" aria-hidden="true"></span>
                            Penerimaan Mahasiswa Baru
                        </span>
                        <h1 class="font-editorial cwcu-hero-anim cwcu-hero-anim-2">
                            Siapkan masa depan,<br>
                            <span class="cwcu-hero-underline">
                                mulai dari sini.
                                <svg viewBox="0 0 280 12" fill="none" aria-hidden="true"><path d="M2 9C75 2 195 2 278 8" stroke="#FDE047" stroke-width="3" stroke-linecap="round"/></svg>
                            </span>
                        </h1>
                        <p class="cwcu-hero-anim cwcu-hero-anim-3">Jelajahi pilihan program studi Universitas (UK) Cipta Wacana Malang dan ikuti proses pendaftaran mahasiswa baru secara online yang terstruktur dan transparan.</p>
                        <div class="d-flex flex-wrap align-items-center gap-3 mt-4 cwcu-hero-anim cwcu-hero-anim-4">
                            <a class="btn btn-light btn-lg fw-bold px-4 rounded-3 text-danger" href="{{ $startUrl }}">{{ auth()->check() ? 'Buka pendaftaran' : 'Daftar sekarang' }} <i class="ti ti-arrow-right ms-1"></i></a>
                            <a class="btn btn-outline-light btn-lg px-4 rounded-3" href="#alur">Lihat alur PMB</a>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5 cwcu-hero-media-anim">
                        <div class="cwcu-hero-frame text-center cwcu-hero-drift">
                            <svg class="cwcu-corner-svg cwcu-corner-tl" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 14V2H14" stroke="currentColor" stroke-width="2"/></svg>
                            <svg class="cwcu-corner-svg cwcu-corner-br" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 14V2H14" stroke="currentColor" stroke-width="2"/></svg>
                            <img src="{{ asset('logo.png') }}" alt="Lambang Universitas (UK) Cipta Wacana Malang" width="150" height="150" class="mb-3">
                            <div class="fw-bold fs-5 text-white">Universitas (UK) Cipta Wacana</div>
                            <div class="small text-white text-opacity-75">Jl. Karel Satsuit Tubun No. 28A, Malang</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- 4 Quick-Info Horizontal Strip -->
    <section class="cwcu-quick-strip" aria-label="Keunggulan Pendaftaran">
        <div class="container">
            <div class="row g-0">
                <div class="col-12 col-sm-6 col-lg-3 cwcu-quick-col">
                    <div class="cwcu-quick-item">
                        <i class="ti ti-device-desktop cwcu-quick-icon" aria-hidden="true"></i>
                        <div>
                            <div class="fw-bold" style="color: var(--cwcu-ink);">Daftar 100% Online</div>
                            <div class="small" style="color: var(--cwcu-secondary);">Praktis dari rumah tanpa antre</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 cwcu-quick-col">
                    <div class="cwcu-quick-item">
                        <i class="ti ti-percentage cwcu-quick-icon" aria-hidden="true"></i>
                        <div>
                            <div class="fw-bold" style="color: var(--cwcu-ink);">Bisa Diangsur</div>
                            <div class="small tabular-nums" style="color: var(--cwcu-secondary);">Awal 50%, lunas saat diterima</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 cwcu-quick-col">
                    <div class="cwcu-quick-item">
                        <i class="ti ti-receipt cwcu-quick-icon" aria-hidden="true"></i>
                        <div>
                            <div class="fw-bold" style="color: var(--cwcu-ink);">Kwitansi Otomatis</div>
                            <div class="small" style="color: var(--cwcu-secondary);">Bukti pembayaran tercatat rapi</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 cwcu-quick-col">
                    <div class="cwcu-quick-item">
                        <i class="ti ti-brand-whatsapp cwcu-quick-icon" aria-hidden="true"></i>
                        <div>
                            <div class="fw-bold" style="color: var(--cwcu-ink);">Didampingi Admin</div>
                            <div class="small" style="color: var(--cwcu-secondary);">Konsultasi cepat via WhatsApp</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami: Editorial Asymmetric -->
    <section class="cwcu-sec cwcu-sec-warm" id="tentang">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5" data-reveal>
                <div class="col-12 col-lg-7">
                    <span class="cwcu-eyebrow"><span class="cwcu-eyebrow-line"></span>Tentang PMB</span>
                    <h2 class="font-editorial cwcu-h2">Mulai perjalanan akademik Anda bersama Universitas (UK) Cipta Wacana</h2>
                    <p class="cwcu-lead mb-4">Portal PMB membantu calon mahasiswa dan orang tua memantau setiap tahap dalam satu tempat: melengkapi biodata, memilih periode dan jalur yang tersedia, mengirim dokumen, hingga memantau hasil seleksi.</p>
                    <ul class="list-unstyled d-grid gap-2 mb-4 fw-semibold" style="color: var(--cwcu-ink);">
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Proses pendaftaran transparan dan mudah dipantau orang tua</li>
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Fleksibilitas pembayaran angsuran (awal 50%, lunas saat diterima)</li>
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Kwitansi resmi diterbitkan otomatis untuk setiap transaksi</li>
                    </ul>
                    <a class="btn btn-cwcu btn-lg px-4 rounded-3" href="{{ $startUrl }}">Jelajahi pendaftaran <i class="ti ti-arrow-up-right ms-1"></i></a>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="cwcu-about-visual">
                        <svg class="cwcu-corner-svg cwcu-corner-tl" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 14V2H14" stroke="currentColor" stroke-width="2"/></svg>
                        <svg class="cwcu-corner-svg cwcu-corner-br" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 14V2H14" stroke="currentColor" stroke-width="2"/></svg>
                        <img src="https://cwcu.ac.id/theme/assets/img/logo2.png" alt="Lambang Universitas (UK) Cipta Wacana Malang" width="156" height="156" loading="lazy" class="mb-3">
                        <div class="fw-bold fs-5" style="color: var(--cwcu-ink);">Universitas (UK) Cipta Wacana</div>
                        <div class="small mt-1" style="color: var(--cwcu-secondary);">Portal Terpadu Penerimaan Mahasiswa Baru</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Penerimaan Mahasiswa Baru: Horizontal Stepper -->
    <section class="cwcu-sec cwcu-sec-white" id="alur">
        <div class="container" data-reveal>
            <div class="row align-items-end mb-4">
                <div class="col-12 col-lg-7">
                    <span class="cwcu-eyebrow"><span class="cwcu-eyebrow-line"></span>Langkah Pendaftaran</span>
                    <h2 class="font-editorial cwcu-h2 mb-2">Alur penerimaan mahasiswa baru</h2>
                    <p class="cwcu-lead mb-0">Ikuti lima tahapan terstruktur dari awal hingga hasil seleksi. Ujian CBT hanya berlaku untuk jalur yang mewajibkannya.</p>
                </div>
                <div class="col-12 col-lg-5 text-lg-end mt-3 mt-lg-0">
                    <a href="{{ route('pmb.admissions') }}" class="cwcu-prodi-link">Cek jalur dibuka <i class="ti ti-arrow-right"></i></a>
                </div>
            </div>

            <ol class="cwcu-stepper" data-stepper>
                <div class="cwcu-stepper-track" aria-hidden="true"><div class="cwcu-stepper-fill"></div></div>
                <li class="cwcu-step">
                    <span class="cwcu-step-num tabular-nums">01</span>
                    <h3 class="h6 fw-bold mb-1" style="color: var(--cwcu-ink);">Masuk atau klaim akun</h3>
                    <p class="mb-0" style="color: var(--cwcu-secondary); font-size: .94rem;">Masuk ke portal. Jika didaftarkan marketing, klaim pendaftaran dengan NIK dan tautan yang dibagikan.</p>
                </li>
                <li class="cwcu-step">
                    <span class="cwcu-step-num tabular-nums">02</span>
                    <h3 class="h6 fw-bold mb-1" style="color: var(--cwcu-ink);">Lengkapi biodata</h3>
                    <p class="mb-0" style="color: var(--cwcu-secondary); font-size: .94rem;">Isi data diri, alamat domisili, dan informasi keluarga atau wali dengan benar.</p>
                </li>
                <li class="cwcu-step">
                    <span class="cwcu-step-num tabular-nums">03</span>
                    <h3 class="h6 fw-bold mb-1" style="color: var(--cwcu-ink);">Pilih jalur &amp; prodi</h3>
                    <p class="mb-0" style="color: var(--cwcu-secondary); font-size: .94rem;">Pilih periode aktif, jalur pendaftaran yang dibuka, dan program studi pilihan Anda.</p>
                </li>
                <li class="cwcu-step">
                    <span class="cwcu-step-num tabular-nums">04</span>
                    <h3 class="h6 fw-bold mb-1" style="color: var(--cwcu-ink);">Berkas &amp; pembayaran</h3>
                    <p class="mb-0" style="color: var(--cwcu-secondary); font-size: .94rem;">Unggah dokumen persyaratan dan bukti transfer (awal min. 50%) untuk diverifikasi.</p>
                </li>
                <li class="cwcu-step">
                    <span class="cwcu-step-num tabular-nums">05</span>
                    <h3 class="h6 fw-bold mb-1" style="color: var(--cwcu-ink);">Ikuti proses seleksi</h3>
                    <p class="mb-0" style="color: var(--cwcu-secondary); font-size: .94rem;">Pantau status verifikasi, ikuti ujian CBT bila diwajibkan, dan lihat hasil seleksi.</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- Katalog Program Studi -->
    <section class="cwcu-sec cwcu-sec-warm cwcu-bg-dots" id="prodi">
        <div class="container position-relative" style="z-index: 1;" data-reveal>
            <div class="row align-items-end mb-4">
                <div class="col-12 col-lg-8">
                    <span class="cwcu-eyebrow"><span class="cwcu-eyebrow-line"></span>Program Studi</span>
                    <h2 class="font-editorial cwcu-h2 mb-2">Katalog Program Studi</h2>
                    <p class="cwcu-lead mb-0">Pilih program studi sesuai minat dan rencana karier Anda di Universitas (UK) Cipta Wacana Malang.</p>
                </div>
            </div>

            @if(($programs ?? collect())->isNotEmpty())
                <div class="row g-3">
                    @foreach($programs as $program)
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="cwcu-prodi-card">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="badge border px-2 py-1 fw-semibold tabular-nums" style="background: var(--cwcu-warm); color: var(--cwcu-ink); border-color: var(--cwcu-border) !important;">{{ $program->jenjang }}</span>
                                    <span class="small fw-semibold tabular-nums" style="color: var(--cwcu-meta);">Kode {{ $program->kode_prodi }}</span>
                                </div>
                                <h3 class="h5 fw-bold mb-2" style="color: var(--cwcu-ink);">{{ $program->nama_prodi }}</h3>
                                <p class="mb-4" style="color: var(--cwcu-secondary); font-size: .95rem; line-height: 1.6;">Program studi jenjang {{ $program->jenjang }} dengan kurikulum terstruktur dan pendampingan akademik.</p>
                                <a class="cwcu-prodi-link" href="{{ $startUrl }}">
                                    Daftar Prodi <i class="ti ti-arrow-right"></i>
                                </a>
                            </article>
                        </div>
                    @endforeach
                    @if($programs->count() % 3 !== 0)
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="cwcu-prodi-consult">
                                <div class="small text-uppercase fw-bold mb-2" style="color: #E5E7EB; letter-spacing: .08em;">Konsultasi Akademik</div>
                                <h3 class="h5 fw-bold mb-2 text-white">Bingung Memilih Prodi?</h3>
                                <p class="mb-4" style="color: #E5E7EB; font-size: .95rem; line-height: 1.65;">Diskusikan minat, prospek karier, dan rincian biaya bersama tim Admin PMB kami lewat WhatsApp.</p>
                                <div class="d-flex flex-wrap gap-2 mt-auto">
                                    <a class="btn btn-light btn-sm px-3 fw-bold" style="color: var(--cwcu-navy);" href="https://wa.me/6288901934037?text={{ urlencode('Halo Admin PMB 1, saya ingin konsultasi mengenai pilihan Program Studi.') }}" target="_blank" rel="noopener">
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

    <!-- Informasi Penting dalam 1 Portal: 3 Kolom Editorial -->
    <section class="cwcu-sec cwcu-sec-white">
        <div class="container" data-reveal>
            <div class="mb-4">
                <span class="cwcu-eyebrow"><span class="cwcu-eyebrow-line"></span>Layanan PMB</span>
                <h2 class="font-editorial cwcu-h2 mb-2">Informasi penting dalam satu portal</h2>
                <p class="cwcu-lead mb-0">Akses cepat kebutuhan utama calon mahasiswa dan orang tua selama proses penerimaan.</p>
            </div>
            <div class="row g-0 border-top border-bottom py-4" style="border-color: var(--cwcu-border) !important;">
                <div class="col-12 col-md-4 cwcu-info-wrap">
                    <article class="cwcu-info-col">
                        <i class="ti ti-file-description fs-3 mb-3" style="color: var(--cwcu-navy);" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--cwcu-ink);">Persyaratan berkas</h3>
                        <p class="mb-3" style="color: var(--cwcu-secondary); font-size: .96rem; line-height: 1.65;">Periksa daftar dokumen yang wajib diunggah dan pantau status verifikasinya secara langsung.</p>
                        <a href="{{ route('pmb.admissions') }}" class="cwcu-prodi-link">Lihat detail <i class="ti ti-arrow-right"></i></a>
                    </article>
                </div>
                <div class="col-12 col-md-4 cwcu-info-wrap">
                    <article class="cwcu-info-col">
                        <i class="ti ti-credit-card fs-3 mb-3" style="color: var(--cwcu-navy);" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--cwcu-ink);">Pembayaran &amp; Angsuran</h3>
                        <p class="mb-3" style="color: var(--cwcu-secondary); font-size: .96rem; line-height: 1.65;">Unggah bukti transfer awal (min. 50%) atau cicilan lanjutan dan dapatkan kwitansi otomatis.</p>
                        <a href="{{ $startUrl }}" class="cwcu-prodi-link">Buka portal <i class="ti ti-arrow-right"></i></a>
                    </article>
                </div>
                <div class="col-12 col-md-4 cwcu-info-wrap">
                    <article class="cwcu-info-col">
                        <i class="ti ti-bell-ringing fs-3 mb-3" style="color: var(--cwcu-navy);" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold mb-2" style="color: var(--cwcu-ink);">Jadwal &amp; Status Seleksi</h3>
                        <p class="mb-3" style="color: var(--cwcu-secondary); font-size: .96rem; line-height: 1.65;">Pantau jadwal jalur yang dibuka, jadwal ujian CBT, dan pengumuman hasil kelulusan.</p>
                        <a href="{{ route('pmb.admissions') }}" class="cwcu-prodi-link">Cek jadwal <i class="ti ti-arrow-right"></i></a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Panduan Pendaftaran: Sharp Split Feature Banner -->
    <section class="cwcu-sec cwcu-sec-warm" id="tutorial">
        <div class="container" data-reveal>
            @guest
                <div class="cwcu-guide-banner mx-auto" style="max-width: 980px;">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-12 col-lg-5">
                            <div class="cwcu-guide-left">
                                <img src="{{ asset('logo.png') }}" alt="" class="cwcu-watermark" aria-hidden="true" loading="lazy">
                                <div class="small text-uppercase fw-bold mb-2" style="color: rgba(255, 255, 255, .82); letter-spacing: .1em;">User Manual Resmi</div>
                                <h2 class="font-editorial h3 fw-bold text-white mb-2">Panduan Pendaftaran Calon Mahasiswa</h2>
                                <p class="mb-0" style="color: rgba(255, 255, 255, .88); font-size: .96rem; line-height: 1.65;">Disusun ringkas dan dilengkapi versi cetak PDF agar mudah dipelajari bersama orang tua.</p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-7 p-4 p-lg-5 d-flex flex-column justify-content-center">
                            <h3 class="h5 fw-bold mb-3" style="color: var(--cwcu-ink);">Materi di dalam panduan:</h3>
                            <ul class="list-unstyled d-grid gap-2 mb-4" style="color: var(--cwcu-body); font-size: .97rem;">
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara membuat akun &amp; melengkapi biodata pendaftar</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara memilih periode, jalur seleksi, &amp; program studi</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Ketentuan unggah berkas, cicilan 50%, &amp; cetak kwitansi</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara mengikuti ujian CBT online (jika jalur mewajibkan)</li>
                            </ul>
                            <div>
                                <a href="{{ route('tutorial.show', ['role' => 'calon-mahasiswa']) }}" class="btn btn-cwcu px-4 py-2 rounded-3">
                                    <i class="ti ti-book me-1"></i> Buka &amp; Unduh Panduan <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-4">
                    <span class="cwcu-eyebrow"><span class="cwcu-eyebrow-line"></span>Panduan &amp; Tutorial</span>
                    <h2 class="font-editorial cwcu-h2 mb-2">Petunjuk Penggunaan Berdasarkan Peran</h2>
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
                                        <i class="ti {{ $roleIcon }} fs-4" style="color: var(--cwcu-crimson);"></i>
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
        <div class="container" data-reveal>
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-12 col-lg-5 cwcu-faq-sticky">
                    <span class="cwcu-eyebrow"><span class="cwcu-eyebrow-line"></span>Tanya Jawab</span>
                    <h2 class="font-editorial cwcu-h2">Pertanyaan yang Sering Diajukan</h2>
                    <p class="cwcu-lead mb-4">Jawaban cepat seputar pendaftaran online, pembayaran angsuran 50%, berkas, dan seleksi.</p>
                    <div class="border rounded-3 p-4" style="border-color: var(--cwcu-border) !important; background: var(--cwcu-warm);">
                        <h3 class="h6 fw-bold mb-1" style="color: var(--cwcu-ink);">Masih punya pertanyaan?</h3>
                        <p class="small mb-3" style="color: var(--cwcu-secondary);">Tim Admin PMB siap membantu Anda secara langsung via WhatsApp.</p>
                        <div class="d-grid gap-2">
                            <a class="btn btn-outline-dark btn-sm rounded-3 fw-semibold" href="https://wa.me/6288901934037?text={{ urlencode('Halo Admin PMB 1 Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran.') }}" target="_blank" rel="noopener">
                                <i class="ti ti-brand-whatsapp me-1 text-success"></i> Admin 1 (0889-0193-4037)
                            </a>
                            <a class="btn btn-outline-dark btn-sm rounded-3 fw-semibold" href="https://wa.me/6285169110532?text={{ urlencode('Halo Admin PMB 2 Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran.') }}" target="_blank" rel="noopener">
                                <i class="ti ti-brand-whatsapp me-1 text-success"></i> Admin 2 (0851-6911-0532)
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-7">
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
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold" id="pmbShowAllFaqBtn" aria-expanded="false">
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
        <div class="cwcu-hero-grid" aria-hidden="true"></div>
        <img src="{{ asset('logo.png') }}" alt="" class="cwcu-watermark" aria-hidden="true" loading="lazy">
        <div class="container position-relative" style="z-index: 1;" data-reveal>
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                <div>
                    <h2 class="font-editorial h2 text-white mb-2">Siap memulai langkah Anda?</h2>
                    <p class="mb-0" style="color: rgba(255, 255, 255, .9); font-size: 1.05rem;">Masuk ke portal dan lihat informasi penerimaan yang sedang dibuka.</p>
                </div>
                <a class="btn btn-light btn-lg rounded-3 fw-bold flex-shrink-0 px-4 text-danger" href="{{ $startUrl }}">{{ auth()->check() ? 'Lanjutkan pendaftaran' : 'Masuk / Daftar' }} <i class="ti ti-arrow-up-right ms-1"></i></a>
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
            });
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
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

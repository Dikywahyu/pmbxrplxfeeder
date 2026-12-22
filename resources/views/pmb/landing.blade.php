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
<style>
    :root {
        --cwcu-red: #C8102E;
        --cwcu-deep: #7F1D1D;
        --cwcu-ink: #111827;
        --cwcu-body: #374151;
        --cwcu-muted: #4B5563;
        --cwcu-meta: #6B7280;
        --cwcu-soft: #FFF7F7;
    }

    body {
        color: var(--cwcu-ink);
        background: #fff;
        font-size: 1rem;
    }

    .pmb-text-heading { color: #111827 !important; }
    .pmb-text-body { color: #374151 !important; }
    .pmb-text-secondary { color: #4B5563 !important; }
    .pmb-text-meta { color: #6B7280 !important; }

    .pmb-utility {
        min-height: 34px;
        background: #f7f7f7;
        color: #58666b;
        font-size: .72rem;
    }

    .pmb-utility a {
        color: inherit;
        text-decoration: none;
    }

    .pmb-public-nav {
        position: sticky;
        z-index: 20;
        top: 0;
        border-bottom: 1px solid #eee;
        background: rgba(255, 255, 255, .97);
        backdrop-filter: blur(12px);
    }

    .pmb-public-nav .container {
        min-height: 76px;
    }

    .pmb-public-logo {
        width: 54px;
        height: 54px;
        object-fit: contain;
    }

    .pmb-public-brand {
        color: #263d43;
        font-size: .98rem;
        font-weight: 800;
        line-height: 1.12;
    }

    .pmb-public-brand small {
        display: block;
        margin-top: .25rem;
        color: #77858a;
        font-size: .65rem;
        font-weight: 600;
        letter-spacing: .08em;
    }

    .pmb-nav-links a:not(.btn) {
        color: #4d5c60;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-cwcu {
        border-color: var(--cwcu-red);
        background: var(--cwcu-red);
        color: #fff;
    }

    .btn-cwcu:hover {
        border-color: var(--cwcu-deep);
        background: var(--cwcu-deep);
        color: #fff;
    }

    .pmb-hero {
        position: relative;
        overflow: hidden;
        min-height: 465px;
        display: flex;
        align-items: center;
        color: #fff;
        background: linear-gradient(105deg, rgba(125, 8, 15, .96), rgba(211, 16, 25, .9) 52%, rgba(239, 63, 48, .75)), radial-gradient(ellipse at 80% 20%, #ffb052, transparent 32%), linear-gradient(135deg, #a90f17, #ed382b);
    }

    .pmb-hero::before {
        position: absolute;
        inset: 0;
        content: '';
        opacity: .2;
        background: repeating-linear-gradient(145deg, transparent 0 42px, rgba(255, 255, 255, .17) 43px 45px, transparent 46px 86px);
        mask-image: linear-gradient(90deg, transparent, #000);
    }

    .pmb-hero::after {
        position: absolute;
        width: 580px;
        height: 580px;
        right: -110px;
        top: -260px;
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 50%;
        box-shadow: 0 0 0 55px rgba(255, 255, 255, .04), 0 0 0 110px rgba(255, 255, 255, .04);
        content: '';
    }

    .pmb-hero-content {
        position: relative;
        z-index: 1;
        padding-top: 4.6rem;
        padding-bottom: 4.6rem;
    }

    .pmb-hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        color: #ffe6bb;
        font-size: .76rem;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .pmb-hero h1 {
        max-width: 760px;
        margin: 1rem 0;
        color: #fff;
        font-size: clamp(2.45rem, 5.2vw, 4.5rem);
        font-weight: 850;
        letter-spacing: -.045em;
        line-height: 1.03;
    }

    .pmb-hero p {
        max-width: 610px;
        color: rgba(255, 255, 255, .88);
        font-size: clamp(1rem, 1.7vw, 1.18rem);
        line-height: 1.75;
    }

    .pmb-hero-actions .btn-light {
        color: var(--cwcu-deep);
    }

    .pmb-hero-mark {
        position: absolute;
        z-index: 0;
        right: 9%;
        bottom: 0;
        display: flex;
        width: min(35vw, 330px);
        height: 85%;
        align-items: flex-end;
        justify-content: center;
        opacity: .19;
    }

    .pmb-hero-mark img {
        width: 100%;
        max-height: 100%;
        object-fit: contain;
        object-position: bottom;
        filter: grayscale(1) brightness(0) invert(1);
    }

    .pmb-landing-carousel {
        position: relative;
        overflow: hidden;
        background: #8d1118;
    }

    .pmb-landing-carousel .carousel-item {
        position: relative;
    }

    .pmb-landing-carousel .pmb-slider-img {
        width: 100%;
        height: auto;
        max-height: 540px;
        object-fit: cover;
        object-position: center;
        display: block;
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

        .pmb-landing-carousel .carousel-control-prev-icon,
        .pmb-landing-carousel .carousel-control-next-icon {
            width: 1rem;
            height: 1rem;
        }

        .pmb-landing-carousel .carousel-indicators {
            margin-bottom: .35rem;
        }
    }

    .pmb-landing-carousel .pmb-slider-caption {
        position: absolute;
        inset: auto 0 0 0;
        padding: 2.5rem 1.5rem 2.25rem;
        background: linear-gradient(180deg, transparent, rgba(16, 24, 40, .78));
        color: #fff;
    }

    .pmb-landing-carousel .carousel-control-prev,
    .pmb-landing-carousel .carousel-control-next {
        width: 48px;
        height: 48px;
        top: 50%;
        transform: translateY(-50%);
        margin: 0 1rem;
        border-radius: 50%;
        background: rgba(15, 23, 42, .45);
        backdrop-filter: blur(4px);
    }

    .pmb-slider-progress {
        width: 100%;
        height: 5px;
        background: rgba(141, 17, 24, .18);
        overflow: hidden;
    }

    .pmb-slider-progress-bar {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #d71920, #ff6b4a);
        transform-origin: left center;
    }

    .pmb-slider-progress-bar.is-running {
        animation: pmbSliderProgress 5s linear forwards;
    }

    @keyframes pmbSliderProgress {
        from { width: 0%; }
        to { width: 100%; }
    }

    .pmb-section {
        padding: 4.4rem 0;
    }

    .pmb-welcome {
        padding-top: 4.8rem;
    }

    .pmb-welcome-art {
        position: relative;
        min-height: 300px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border-radius: 1.4rem;
        background: linear-gradient(145deg, #fff1ed, #ffe3dc);
    }

    .pmb-welcome-art::before,
    .pmb-welcome-art::after {
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(195, 32, 35, .15);
        border-radius: 50%;
        content: '';
    }

    .pmb-welcome-art::before {
        left: -80px;
        top: -100px;
        box-shadow: 0 0 0 30px rgba(195, 32, 35, .035), 0 0 0 60px rgba(195, 32, 35, .035);
    }

    .pmb-welcome-art::after {
        right: -100px;
        bottom: -130px;
    }

    .pmb-welcome-art img {
        position: relative;
        z-index: 1;
        width: 158px;
        height: 158px;
        object-fit: contain;
        filter: drop-shadow(0 14px 18px rgba(99, 21, 23, .12));
        animation: pmbFloat 6s ease-in-out infinite;
    }

    .pmb-welcome-copy h2 {
        color: var(--cwcu-ink);
        font-size: clamp(1.85rem, 3vw, 2.6rem);
        font-weight: 820;
        letter-spacing: -.035em;
    }

    .pmb-welcome-copy p {
        color: var(--cwcu-body);
        font-size: 1.06rem;
        line-height: 1.82;
    }

    .pmb-section-heading {
        max-width: 740px;
        margin: 0 auto 2.2rem;
        text-align: center;
    }

    .pmb-section-heading .eyebrow {
        display: inline-block;
        padding: .3rem .85rem;
        border-radius: 999px;
        background: #fff0ee;
        color: var(--cwcu-red);
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: .12em;
    }

    .pmb-section-heading h2 {
        margin: .6rem 0 .65rem;
        color: var(--cwcu-ink);
        font-size: clamp(1.8rem, 3vw, 2.45rem);
        font-weight: 820;
        letter-spacing: -.03em;
    }

    .pmb-section-heading p {
        color: var(--cwcu-body);
        font-size: 1.05rem;
        line-height: 1.75;
    }

    .pmb-section-ornament {
        position: relative;
        overflow: hidden;
    }

    .pmb-ornament-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        z-index: 0;
        animation: pmbFloat 8s ease-in-out infinite;
    }

    .pmb-ornament-orb-1 {
        width: 320px;
        height: 320px;
        top: -90px;
        right: -110px;
        background: radial-gradient(circle, rgba(215, 25, 32, .08), transparent 70%);
    }

    .pmb-ornament-orb-2 {
        width: 260px;
        height: 260px;
        bottom: -80px;
        left: -90px;
        background: radial-gradient(circle, rgba(245, 158, 11, .1), transparent 70%);
        animation-delay: -3s;
    }

    .pmb-ornament-dots {
        background-color: #fffbfa;
        background-image: radial-gradient(rgba(215, 25, 32, .09) 1.25px, transparent 1.25px);
        background-size: 24px 24px;
    }

    .pmb-trust-strip {
        margin-top: 1.5rem;
        position: relative;
        z-index: 2;
    }

    .pmb-trust-item {
        display: flex;
        align-items: center;
        gap: .9rem;
        height: 100%;
        padding: 1.1rem 1.2rem;
        border: 1px solid rgba(226, 232, 240, .95);
        border-top: 3px solid #C8102E;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, .08);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .pmb-trust-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(200, 16, 46, .14);
    }

    .pmb-trust-icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border-radius: .85rem;
        background: linear-gradient(135deg, #fff0ee, #ffe0dc);
        color: var(--cwcu-red);
        font-size: 1.4rem;
    }

    @keyframes pmbFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    .pmb-reveal {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity .55s ease, transform .55s ease;
    }

    .pmb-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        .pmb-welcome-art img,
        .pmb-ornament-orb {
            animation: none;
        }
        .pmb-reveal {
            opacity: 1;
            transform: none;
            transition: none;
        }
    }

    .pmb-program-section {
        background-color: #fff9f7;
        background-image: radial-gradient(rgba(190, 35, 38, .075) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    .pmb-program-card {
        position: relative;
        height: 100%;
        min-height: 205px;
        overflow: hidden;
        padding: 1.4rem;
        border-radius: 1.1rem;
        background: linear-gradient(145deg, #e9272b, #b30e1b);
        color: #fff;
        box-shadow: 0 12px 24px rgba(138, 17, 24, .13);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .pmb-program-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 17px 30px rgba(138, 17, 24, .2);
    }

    .pmb-program-card::after {
        position: absolute;
        width: 150px;
        height: 150px;
        right: -70px;
        bottom: -80px;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: 50%;
        box-shadow: 0 0 0 20px rgba(255, 255, 255, .06);
        content: '';
    }

    .pmb-program-card .icon {
        display: grid;
        width: 45px;
        height: 45px;
        margin-bottom: 2.1rem;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: 13px;
        background: rgba(255, 255, 255, .13);
        font-size: 1.3rem;
    }

    .pmb-program-card h3 {
        position: relative;
        z-index: 1;
        margin: 0;
        color: #fff;
        font-size: 1.02rem;
        font-weight: 750;
    }

    .pmb-program-card p {
        position: relative;
        z-index: 1;
        margin: .4rem 0 0;
        color: rgba(255, 255, 255, .77);
        font-size: .78rem;
    }

    .pmb-flow-card,
    .pmb-help-card {
        height: 100%;
        border: 1px solid #f0e7e5;
        border-radius: 1.15rem;
        background: #fff;
        box-shadow: 0 12px 30px rgba(50, 42, 41, .055);
    }

    .pmb-flow-card {
        padding: clamp(1rem, 3vw, 2rem);
    }

    .pmb-schedule-panel {
        padding: 1.25rem;
        border: 1px solid #f0e7e5;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 10px 25px rgba(50, 42, 41, .045);
    }

    .pmb-schedule-item {
        padding: 1rem 0;
        border-top: 1px solid #f1eceb;
    }

    .pmb-schedule-dates {
        color: #53666c;
        font-size: .8rem;
    }

    .pmb-schedule-empty {
        display: flex;
        min-height: 115px;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        border-top: 1px solid #f1eceb;
        color: var(--cwcu-muted);
        font-size: .88rem;
    }

    .pmb-schedule-empty i {
        color: #bd4b4e;
        font-size: 1.15rem;
    }

    .pmb-flow {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 1rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .pmb-flow-step {
        position: relative;
        min-width: 0;
        padding: 0rem .6rem;
        text-align: center;
    }

    .pmb-flow-step:not(:last-child)::after {
        position: absolute;
        z-index: 0;
        top: 30px;
        left: calc(50% + 31px);
        width: calc(100% - 46px);
        border-top: 2px dashed #e9b9b5;
        content: '';
    }

    .pmb-flow-number {
        position: relative;
        z-index: 1;
        display: grid;
        width: 60px;
        height: 60px;
        margin: 0 auto 1rem;
        place-items: center;
        border: 5px solid #fff1ef;
        border-radius: 50%;
        background: linear-gradient(135deg, #f0463b, var(--cwcu-deep));
        color: #fff;
        font-size: 1.3rem;
        box-shadow: 0 6px 16px rgba(194, 34, 38, .2);
    }

    .pmb-flow-step h3 {
        font-size: 1.04rem;
        font-weight: 750;
        color: var(--cwcu-ink);
    }

    .pmb-flow-step p {
        margin: 0;
        color: var(--cwcu-muted);
        font-size: .95rem;
        line-height: 1.7;
    }

    .pmb-flow-caption {
        margin: 1.1rem 0 0;
        padding: .85rem 1rem;
        border-radius: .8rem;
        background: #fff4f1;
        color: #68585a;
        font-size: .84rem;
    }

    .pmb-help-card {
        padding: 1.5rem;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .pmb-help-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, .08);
    }

    .pmb-help-card .icon {
        color: var(--cwcu-red);
        font-size: 1.65rem;
    }

    .pmb-help-card h3 {
        margin-top: .75rem;
        font-size: 1.12rem;
        font-weight: 750;
        color: var(--cwcu-ink);
    }

    .pmb-help-card p {
        color: var(--cwcu-muted);
        font-size: .97rem;
        line-height: 1.7;
    }

    .pmb-prodi-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.4rem;
        border: 1px solid #f0e4e2;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 8px 22px rgba(70, 32, 30, .05);
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .pmb-prodi-card:hover {
        transform: translateY(-4px);
        border-color: #e4b4b0;
        box-shadow: 0 14px 28px rgba(115, 33, 31, .11);
    }

    .pmb-prodi-icon {
        display: grid;
        width: 46px;
        height: 46px;
        place-items: center;
        border-radius: .85rem;
        background: #fff0ee;
        color: var(--cwcu-red);
        font-size: 1.35rem;
    }

    .pmb-faq-accordion .accordion-item {
        border: 1px solid #e6d8d6;
        border-radius: 1rem !important;
        overflow: hidden;
        margin-bottom: .9rem;
        background: #fff;
        box-shadow: 0 6px 18px rgba(15, 23, 42, .04);
    }

    .pmb-faq-accordion .accordion-button {
        font-size: 1.06rem;
        font-weight: 700;
        line-height: 1.5;
        padding: 1.15rem 1.35rem;
        color: var(--cwcu-ink);
        background: #fff;
        box-shadow: none;
    }

    .pmb-faq-accordion .accordion-button:not(.collapsed) {
        color: var(--cwcu-red);
        background: #fff5f4;
    }

    .pmb-faq-accordion .accordion-body {
        padding: 1.15rem 1.35rem 1.3rem;
        font-size: 1.02rem;
        line-height: 1.8;
        color: #374151;
        background: #fff;
    }

    .pmb-cta {
        position: relative;
        overflow: hidden;
        padding: clamp(2rem, 4.5vw, 3.25rem);
        border-radius: 1.5rem;
        background: linear-gradient(120deg, #7F1D1D 0%, #B91C1C 55%, #C8102E 100%);
        color: #fff;
        box-shadow: 0 20px 44px rgba(127, 29, 29, .24);
    }

    .pmb-cta::before {
        position: absolute;
        inset: 0;
        content: '';
        opacity: .16;
        background: repeating-linear-gradient(135deg, transparent 0 36px, rgba(255, 255, 255, .18) 37px 39px, transparent 40px 76px);
        pointer-events: none;
    }

    .pmb-cta::after {
        position: absolute;
        width: 340px;
        height: 340px;
        right: -90px;
        top: -140px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .25);
        box-shadow: 0 0 0 40px rgba(255, 255, 255, .05), 0 0 0 80px rgba(255, 255, 255, .04);
        content: '';
        pointer-events: none;
    }

    .pmb-cta h2 {
        color: #fff;
        font-weight: 800;
    }

    .pmb-cta p {
        color: rgba(255, 255, 255, .92);
        font-size: 1.05rem;
    }

    .pmb-public-footer {
        padding: 3.5rem 0 1.75rem;
        background: #111827;
        color: #E5E7EB;
        font-size: .94rem;
    }

    .pmb-footer-logo {
        width: 52px;
        height: 52px;
        object-fit: contain;
        background: #fff;
        border-radius: .75rem;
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

    .pmb-bg-white { background: #FFFFFF; }
    .pmb-bg-blush { background: #FFF7F7; }
    .pmb-bg-slate { background: #F8FAFC; }

    .pmb-floating-pill {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .45rem .85rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, .96);
        border: 1px solid rgba(200, 16, 46, .16);
        color: #111827;
        font-size: .82rem;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .1);
    }

    .pmb-floating-pill i {
        color: #C8102E;
    }

    .pmb-prodi-cta-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.5rem;
        border-radius: 1rem;
        background: linear-gradient(145deg, #7F1D1D, #B91C1C);
        color: #fff;
        box-shadow: 0 14px 30px rgba(127, 29, 29, .22);
    }

    .pmb-help-card {
        position: relative;
        overflow: hidden;
        border-top: 4px solid #C8102E;
    }

    .pmb-help-card.is-gold { border-top-color: #F59E0B; }
    .pmb-help-card.is-slate { border-top-color: #111827; }

    .pmb-guide-showcase {
        max-width: 920px;
        margin: 0 auto;
        border: 1px solid #F1D5D5;
        border-radius: 1.25rem;
        background: #FFFFFF;
        box-shadow: 0 14px 34px rgba(15, 23, 42, .07);
        overflow: hidden;
    }

    .pmb-guide-preview {
        background: linear-gradient(145deg, #7F1D1D, #C8102E);
        color: #fff;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .pmb-guide-preview::after {
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 18px solid rgba(255, 255, 255, .1);
        content: '';
    }

    .pmb-faq-accordion .accordion-item {
        border-left: 4px solid transparent;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .pmb-faq-accordion .accordion-item:has(.accordion-collapse.show) {
        border-left-color: #C8102E;
        box-shadow: 0 10px 26px rgba(200, 16, 46, .09);
    }

    @media (min-width: 992px) {
        .pmb-trust-strip {
            margin-top: -2.25rem;
        }
    }

    @media(max-width:767.98px) {
        .pmb-utility {
            display: none;
        }

        .pmb-public-nav .container {
            min-height: 66px;
        }

        .pmb-public-logo {
            width: 43px;
            height: 43px;
        }

        .pmb-public-brand {
            font-size: .83rem;
        }

        .pmb-public-brand small {
            font-size: .55rem;
        }

        .pmb-nav-links .nav-extra {
            display: none !important;
        }

        .pmb-hero {
            min-height: 420px;
        }

        .pmb-hero-content {
            padding-top: 3.8rem;
            padding-bottom: 3.8rem;
        }

        .pmb-hero-mark {
            right: -9%;
            width: 55vw;
            opacity: .12;
        }

        .pmb-section {
            padding: 3.3rem 0;
        }

        .pmb-welcome {
            padding-top: 3rem;
        }

        .pmb-welcome-art {
            min-height: 220px;
        }

        .pmb-welcome-art img {
            width: 120px;
            height: 120px;
        }

        .pmb-flow {
            display: block;
        }

        .pmb-flow-step {
            display: grid;
            grid-template-columns: 50px minmax(0, 1fr);
            gap: .1rem .8rem;
            padding: .55rem 0 1.1rem;
            text-align: left;
        }

        .pmb-flow-number {
            grid-row: span 2;
            width: 46px;
            height: 46px;
            margin: 0;
            border-width: 4px;
            font-size: 1.05rem;
        }

        .pmb-flow-step:not(:last-child)::after {
            top: 49px;
            left: 22px;
            width: 0;
            height: calc(100% - 55px);
            border-top: 0;
            border-left: 2px dashed #e9b9b5;
        }

        .pmb-flow-step h3 {
            margin: .12rem 0 .2rem;
        }

        .pmb-flow-step p {
            grid-column: 2;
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
        <section class="pmb-hero">
            <div class="container pmb-hero-content">
                <span class="pmb-hero-kicker"><i class="ti ti-award"></i> Penerimaan Mahasiswa Baru</span>
                <h1>Siapkan masa depan,<br>mulai dari sini.</h1>
                <p>Jelajahi pilihan program studi Universitas (UK) Cipta Wacana dan ikuti proses pendaftaran mahasiswa baru secara online.</p>
                <div class="pmb-hero-actions d-flex flex-wrap align-items-center gap-2 mt-4">
                    <a class="btn btn-light btn-lg fw-semibold rounded-pill px-4" href="{{ $startUrl }}"><i class="ti ti-arrow-right me-1"></i>{{ auth()->check() ? 'Buka pendaftaran' : 'Daftar sekarang' }}</a>
                    <a class="btn btn-outline-light btn-lg rounded-pill px-4" href="#alur">Lihat alur PMB</a>
                </div>
            </div>
            <div class="pmb-hero-mark" aria-hidden="true"><img src="{{ asset('logo.png') }}" alt=""></div>
        </section>
    @endif

    <section class="pmb-trust-strip pb-2">
        <div class="container">
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-xl-3" data-reveal>
                    <div class="pmb-trust-item">
                        <span class="pmb-trust-icon"><i class="ti ti-device-desktop"></i></span>
                        <div>
                            <div class="fw-bold pmb-text-heading">Daftar 100% Online</div>
                            <div class="small pmb-text-secondary">Praktis dari rumah tanpa antre</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3" data-reveal>
                    <div class="pmb-trust-item">
                        <span class="pmb-trust-icon"><i class="ti ti-percentage"></i></span>
                        <div>
                            <div class="fw-bold pmb-text-heading">Bisa Diangsur</div>
                            <div class="small pmb-text-secondary">Lunas saat diterima</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3" data-reveal>
                    <div class="pmb-trust-item">
                        <span class="pmb-trust-icon"><i class="ti ti-receipt"></i></span>
                        <div>
                            <div class="fw-bold pmb-text-heading">Kwitansi Otomatis</div>
                            <div class="small pmb-text-secondary">Bukti pembayaran tercatat rapi</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3" data-reveal>
                    <div class="pmb-trust-item">
                        <span class="pmb-trust-icon"><i class="ti ti-brand-whatsapp"></i></span>
                        <div>
                            <div class="fw-bold pmb-text-heading">Didampingi Admin</div>
                            <div class="small pmb-text-secondary">Konsultasi cepat via WhatsApp</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pmb-section pmb-welcome pmb-bg-white pmb-section-ornament" id="tentang">
        <span class="pmb-ornament-orb pmb-ornament-orb-1" aria-hidden="true"></span>
        <span class="pmb-ornament-orb pmb-ornament-orb-2" aria-hidden="true"></span>
        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center g-4 g-lg-5" data-reveal>
                <div class="col-12 col-lg-5">
                    <div class="pmb-welcome-art p-4">
                        <img src="https://cwcu.ac.id/theme/assets/img/logo2.png" alt="Lambang Universitas (UK) Cipta Wacana Malang" width="158" height="158" loading="lazy">
                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3 position-relative" style="z-index: 2;">
                            <span class="pmb-floating-pill"><i class="ti ti-clock"></i>Daftar Online 24/7</span>
                            <span class="pmb-floating-pill"><i class="ti ti-git-merge"></i>Alur Terintegrasi</span>
                            <span class="pmb-floating-pill"><i class="ti ti-headset"></i>Pendampingan PMB</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-7 pmb-welcome-copy">
                    <span class="pmb-section-heading eyebrow text-start d-inline-block mb-2">SELAMAT DATANG</span>
                    <h2>Mulai perjalanan akademik Anda bersama Universitas (UK) Cipta Wacana</h2>
                    <p>Portal PMB membantu calon mahasiswa dan orang tua memantau setiap tahap dalam satu tempat: melengkapi biodata, memilih periode dan jalur yang tersedia, mengirim dokumen, hingga memantau hasil seleksi.</p>
                    <ul class="list-unstyled d-grid gap-2 my-3 pmb-text-heading fw-semibold">
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Proses pendaftaran transparan dan mudah dipantau orang tua</li>
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Fleksibilitas pembayaran angsuran</li>
                        <li><i class="ti ti-circle-check text-danger me-2"></i>Kwitansi resmi diterbitkan otomatis untuk setiap transaksi</li>
                    </ul>
                    <a class="btn btn-cwcu btn-lg rounded-pill px-4 mt-1" href="{{ $startUrl }}">Jelajahi pendaftaran <i class="ti ti-arrow-up-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="pmb-section pmb-bg-blush pmb-section-ornament pmb-ornament-dots" id="alur">
        <div class="container position-relative" style="z-index: 1;" data-reveal>
            <div class="pmb-section-heading"><span class="eyebrow">LANGKAH PENDAFTARAN</span>
                <h2>Alur penerimaan mahasiswa baru</h2>
                <p>Ikuti tahapan pendaftaran dari awal hingga hasil seleksi. Ujian CBT hanya berlaku untuk jalur yang mewajibkannya.</p>
            </div>
            <div class="pmb-flow-card">
                <ol class="pmb-flow">
                    <li class="pmb-flow-step"><span class="pmb-flow-number">1</span>
                        <h3>Masuk atau klaim akun</h3>
                        <p>Masuk ke portal. Jika didaftarkan marketing, klaim pendaftaran dengan NIK dan tautan yang dibagikan.</p>
                    </li>
                    <li class="pmb-flow-step"><span class="pmb-flow-number">2</span>
                        <h3>Lengkapi biodata</h3>
                        <p>Isi data diri dan informasi keluarga dengan benar.</p>
                    </li>
                    <li class="pmb-flow-step"><span class="pmb-flow-number">3</span>
                        <h3>Pilih jalur &amp; program</h3>
                        <p>Pilih periode, jalur yang dibuka, dan program studi.</p>
                    </li>
                    <li class="pmb-flow-step"><span class="pmb-flow-number">4</span>
                        <h3>Kirim berkas &amp; pembayaran</h3>
                        <p>Unggah dokumen persyaratan dan bukti pembayaran untuk diverifikasi.</p>
                    </li>
                    <li class="pmb-flow-step"><span class="pmb-flow-number">5</span>
                        <h3>Ikuti proses seleksi</h3>
                        <p>Pantau status, ikuti ujian bila diwajibkan, dan lihat hasil seleksi.</p>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <section class="pmb-section pmb-bg-slate pmb-section-ornament pmb-ornament-dots" id="prodi">
        <span class="pmb-ornament-orb pmb-ornament-orb-1" aria-hidden="true"></span>
        <div class="container position-relative" style="z-index: 1;" data-reveal>
            <div class="pmb-section-heading">
                <span class="eyebrow">PROGRAM STUDI</span>
                <h2>Katalog Program Studi</h2>
                <p>Pilih program studi unggulan sesuai minat dan rencana karier Anda di Universitas (UK) Cipta Wacana.</p>
            </div>
            @if(($programs ?? collect())->isNotEmpty())
                <div class="row g-3">
                    @foreach($programs as $program)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="pmb-prodi-card">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                    <span class="pmb-prodi-icon"><i class="ti ti-school"></i></span>
                                    <span class="badge rounded-pill bg-danger-subtle text-danger fw-semibold px-3 py-2">{{ $program->jenjang }}</span>
                                </div>
                                <h3 class="h5 fw-bold mb-1 pmb-text-heading">{{ $program->nama_prodi }}</h3>
                                <div class="small pmb-text-meta mb-2">Kode Prodi: <code style="color:#B91C1C;">{{ $program->kode_prodi }}</code></div>
                                <p class="pmb-text-secondary mb-3" style="font-size: .95rem; line-height: 1.6;">Program studi jenjang {{ $program->jenjang }} {{ $program->nama_prodi }}</p>
                                <a class="btn btn-sm btn-outline-danger rounded-pill mt-auto align-self-start px-3 fw-semibold" href="{{ $startUrl }}">
                                    Daftar Prodi <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </article>
                        </div>
                    @endforeach
                    @if($programs->count() % 3 !== 0)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="pmb-prodi-cta-card">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                    <span class="d-grid rounded-3 bg-white bg-opacity-10 text-white" style="width:48px;height:48px;place-items:center;font-size:1.4rem;"><i class="ti ti-messages"></i></span>
                                    <span class="badge rounded-pill bg-warning text-dark fw-bold px-3 py-2">Konsultasi Gratis</span>
                                </div>
                                <h3 class="h5 fw-bold mb-2 text-white">Bingung Memilih Prodi?</h3>
                                <p class="text-white text-opacity-90 mb-3" style="font-size: .96rem; line-height: 1.65;">Diskusikan minat, prospek karier, dan rincian biaya bersama tim Admin PMB kami lewat WhatsApp.</p>
                                <div class="d-flex flex-wrap gap-2 mt-auto">
                                    <a class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-danger" href="https://wa.me/6288901934037?text={{ urlencode('Halo Admin PMB 1, saya ingin konsultasi mengenai pilihan Program Studi.') }}" target="_blank" rel="noopener">
                                        <i class="ti ti-brand-whatsapp me-1"></i>Admin 1
                                    </a>
                                    <a class="btn btn-outline-light btn-sm rounded-pill px-3 fw-bold" href="https://wa.me/6285169110532?text={{ urlencode('Halo Admin PMB 2, saya ingin konsultasi mengenai pilihan Program Studi.') }}" target="_blank" rel="noopener">
                                        <i class="ti ti-brand-whatsapp me-1"></i>Admin 2
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endif
                </div>
            @else
                <div class="alert alert-light border text-center pmb-text-secondary mb-0">Daftar program studi sedang disiapkan oleh Admin PMB.</div>
            @endif
        </div>
    </section>

    <section class="pmb-section pmb-bg-white">
        <div class="container" data-reveal>
            <div class="pmb-section-heading"><span class="eyebrow">LAYANAN PMB</span>
                <h2>Informasi penting dalam satu portal</h2>
                <p>Akses cepat kebutuhan utama calon mahasiswa dan orang tua selama proses penerimaan.</p>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <article class="pmb-help-card d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="pmb-prodi-icon"><i class="ti ti-file-description"></i></span>
                            <span class="badge bg-danger-subtle text-danger fw-bold">01</span>
                        </div>
                        <h3>Persyaratan berkas</h3>
                        <p>Periksa daftar dokumen yang wajib diunggah dan pantau status verifikasinya secara langsung.</p>
                        <a href="{{ route('pmb.admissions') }}" class="text-danger fw-bold text-decoration-none mt-auto">Lihat detail <i class="ti ti-arrow-right ms-1"></i></a>
                    </article>
                </div>
                <div class="col-12 col-md-4">
                    <article class="pmb-help-card is-gold d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="pmb-prodi-icon" style="background:#fef3c7;color:#b45309;"><i class="ti ti-credit-card"></i></span>
                            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold">02</span>
                        </div>
                        <h3>Pembayaran &amp; Angsuran</h3>
                        <p>Unggah bukti transfer awal (min. 50%) atau cicilan lanjutan dan dapatkan kwitansi otomatis.</p>
                        <a href="{{ $startUrl }}" class="text-danger fw-bold text-decoration-none mt-auto">Buka portal <i class="ti ti-arrow-right ms-1"></i></a>
                    </article>
                </div>
                <div class="col-12 col-md-4">
                    <article class="pmb-help-card is-slate d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="pmb-prodi-icon" style="background:#F3F4F6;color:#111827;"><i class="ti ti-bell-ringing"></i></span>
                            <span class="badge fw-bold" style="background:#F3F4F6;color:#111827;">03</span>
                        </div>
                        <h3>Jadwal &amp; Status Seleksi</h3>
                        <p>Pantau jadwal jalur yang dibuka, jadwal ujian CBT, dan pengumuman hasil kelulusan.</p>
                        <a href="{{ route('pmb.admissions') }}" class="text-danger fw-bold text-decoration-none mt-auto">Cek jadwal <i class="ti ti-arrow-right ms-1"></i></a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="pmb-section pmb-bg-blush" id="tutorial">
        <div class="container" data-reveal>
            <div class="pmb-section-heading">
                <span class="eyebrow">PANDUAN &amp; TUTORIAL</span>
                <h2>{{ auth()->check() ? 'Petunjuk Penggunaan Berdasarkan Peran' : 'Panduan Pendaftaran Calon Mahasiswa' }}</h2>
                <p>{{ auth()->check() ? 'Panduan langkah demi langkah menjalankan sistem PMB untuk masing-masing peran pengguna.' : 'Panduan lengkap langkah demi langkah pendaftaran online untuk calon mahasiswa baru dan orang tua.' }}</p>
            </div>
            @guest
                <div class="pmb-guide-showcase">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-12 col-md-5">
                            <div class="pmb-guide-preview">
                                <span class="badge bg-warning text-dark fw-bold mb-3 px-3 py-2 rounded-pill">USER MANUAL RESMI</span>
                                <h3 class="h4 fw-bold text-white mb-2">Buku Panduan Calon Mahasiswa</h3>
                                <p class="text-white text-opacity-90 mb-0" style="font-size: .95rem; line-height: 1.65;">Dilengkapi langkah visual &amp; versi cetak PDF agar mudah dipelajari bersama keluarga.</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-7 p-4 p-lg-5 d-flex flex-column justify-content-center">
                            <h4 class="h5 fw-bold pmb-text-heading mb-3">Apa saja yang dibahas dalam panduan?</h4>
                            <ul class="list-unstyled d-grid gap-2 mb-4 pmb-text-body" style="font-size: .98rem;">
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara membuat akun &amp; melengkapi biodata pendaftar</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara memilih periode, jalur seleksi, &amp; program studi</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Ketentuan unggah berkas, cicilan 50%, &amp; cetak kwitansi</li>
                                <li><i class="ti ti-check text-danger me-2 fw-bold"></i>Cara mengikuti ujian CBT online (jika jalur mewajibkan)</li>
                            </ul>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('tutorial.show', ['role' => 'calon-mahasiswa']) }}" class="btn btn-cwcu rounded-pill px-4 py-2 fw-semibold">
                                    <i class="ti ti-book-2 me-1"></i> Buka Panduan Lengkap <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="row g-3">
                    <div class="col-12 col-md-6 col-lg-4">
                        <a href="{{ route('tutorial.show', ['role' => 'calon-mahasiswa']) }}" class="text-decoration-none text-dark">
                            <div class="card h-100 border shadow-sm rounded-3 p-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="ti ti-user fs-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="h6 mb-1 fw-bold">Calon Mahasiswa</h4>
                                        <p class="small text-muted mb-0">Biodata, pilih jalur, upload berkas &amp; CBT</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('tutorial.show', ['role' => 'marketing-pmb']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border shadow-sm rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="ti ti-speakerphone fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold">Marketing PMB</h4>
                                    <p class="small text-muted mb-0">Tautan referral, input calon &amp; klaim akun</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('tutorial.show', ['role' => 'petugas-pendaftaran']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border shadow-sm rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-info bg-opacity-10 text-info p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="ti ti-user-check fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold">Petugas Pendaftaran</h4>
                                    <p class="small text-muted mb-0">Kelola data pendaftar &amp; pemeringkatan desil</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('tutorial.show', ['role' => 'verifikator-berkas']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border shadow-sm rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="ti ti-file-check fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold">Verifikator Berkas</h4>
                                    <p class="small text-muted mb-0">Pemeriksaan dokumen &amp; validasi kelengkapan</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('tutorial.show', ['role' => 'petugas-keuangan']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border shadow-sm rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="ti ti-wallet fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold">Petugas Keuangan</h4>
                                    <p class="small text-muted mb-0">Verifikasi bukti bayar pendaftaran &amp; SPP</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('tutorial.show', ['role' => 'pengelola-cbt']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border shadow-sm rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="ti ti-device-laptop fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold">Pengelola CBT</h4>
                                    <p class="small text-muted mb-0">Bank soal, paket ujian &amp; penilaian otomatis/esai</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('tutorial.show', ['role' => 'admin-pmb']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border shadow-sm rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="ti ti-settings fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold">Admin PMB</h4>
                                    <p class="small text-muted mb-0">Pengaturan periode, jalur, prodi &amp; syarat</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('tutorial.show', ['role' => 'pimpinan-pmb']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border shadow-sm rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="ti ti-chart-dots fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold">Pimpinan PMB</h4>
                                    <p class="small text-muted mb-0">Monitoring statistik, konversi &amp; laporan</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('tutorial.show', ['role' => 'super-admin']) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 border shadow-sm rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-dark bg-opacity-10 text-dark p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="ti ti-shield-lock fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold">Super Admin</h4>
                                    <p class="small text-muted mb-0">Role user, pindah marketing &amp; kendali penuh</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('tutorial.index') }}" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-semibold">
                    <i class="ti ti-layout-grid me-1"></i> Buka Halaman Pusat Panduan Lengkap
                </a>
            </div>
            @endguest
        </div>
    </section>

    <section class="pmb-section pmb-bg-slate pmb-section-ornament pmb-ornament-dots" id="faq">
        <span class="pmb-ornament-orb pmb-ornament-orb-2" aria-hidden="true"></span>
        <div class="container position-relative" style="z-index: 1;" data-reveal>
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-12 col-lg-5">
                    <span class="pmb-section-heading eyebrow text-start d-inline-block mb-2">TANYA JAWAB</span>
                    <h2 class="fw-bold mb-3" style="font-size: clamp(1.75rem, 3vw, 2.3rem); color: #111827;">Pertanyaan yang Sering Diajukan</h2>
                    <p class="pmb-text-body mb-4" style="font-size: 1.02rem; line-height: 1.75;">Jawaban cepat seputar pendaftaran online, pembayaran angsuran, berkas, dan seleksi.</p>
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="pmb-trust-icon"><i class="ti ti-help"></i></span>
                            <div>
                                <h3 class="h6 fw-bold mb-0 pmb-text-heading">Masih punya pertanyaan?</h3>
                                <small class="pmb-text-secondary">Tim Admin PMB siap membantu Anda</small>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <a class="btn btn-success rounded-pill fw-semibold w-100" href="https://wa.me/6288901934037?text={{ urlencode('Halo Admin PMB 1 Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran.') }}" target="_blank" rel="noopener">
                                <i class="ti ti-brand-whatsapp me-1"></i> Chat Admin 1 (0889-0193-4037)
                            </a>
                            <a class="btn btn-outline-success rounded-pill fw-semibold w-100" href="https://wa.me/6285169110532?text={{ urlencode('Halo Admin PMB 2 Universitas (UK) Cipta Wacana, saya ingin bertanya mengenai pendaftaran.') }}" target="_blank" rel="noopener">
                                <i class="ti ti-brand-whatsapp me-1"></i> Chat Admin 2 (0851-6911-0532)
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="accordion pmb-faq-accordion" id="pmbFaqAccordion">
                        @foreach($faqItems as $idx => $faq)
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="pmbFaqHeading{{ $idx }}">
                                    <button class="accordion-button {{ $idx === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#pmbFaqCollapse{{ $idx }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}" aria-controls="pmbFaqCollapse{{ $idx }}">
                                        {{ $faq['q'] }}
                                    </button>
                                </h3>
                                <div id="pmbFaqCollapse{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" aria-labelledby="pmbFaqHeading{{ $idx }}" data-bs-parent="#pmbFaqAccordion">
                                    <div class="accordion-body">
                                        {{ $faq['a'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 pmb-bg-white">
        <div class="container" data-reveal>
            <div class="pmb-cta d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="position-relative" style="z-index: 1;">
                    <h2 class="h3 mb-2">Siap memulai langkah Anda?</h2>
                    <p class="mb-0">Masuk ke portal dan lihat informasi penerimaan yang sedang dibuka.</p>
                </div>
                <a class="btn btn-light btn-lg rounded-pill fw-bold flex-shrink-0 position-relative text-danger px-4" style="z-index: 1;" href="{{ $startUrl }}">{{ auth()->check() ? 'Lanjutkan pendaftaran' : 'Masuk / Daftar' }} <i class="ti ti-arrow-up-right ms-1"></i></a>
            </div>
        </div>
    </section>
</main>

@include('pmb.partials.public-footer')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const revealItems = document.querySelectorAll('[data-reveal]');
        if (revealItems.length) {
            revealItems.forEach((el) => el.classList.add('pmb-reveal'));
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

        const carouselEl = document.getElementById('pmbLandingCarousel');
        const progressBar = document.getElementById('pmbSliderProgressBar');
        if (!carouselEl || !progressBar || !window.bootstrap?.Carousel) return;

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
    });
</script>
@endpush

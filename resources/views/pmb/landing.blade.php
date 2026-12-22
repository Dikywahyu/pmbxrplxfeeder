@extends('layouts.pmb-public')

@section('title', 'PMB Universitas (Uk) Cipta Wacana | Pendaftaran Mahasiswa Baru')
@section('meta_description', 'Daftar kuliah di Universitas (UK) Cipta Wacana. Temukan informasi jalur dan jadwal PMB, persyaratan, program studi, serta alur pendaftaran mahasiswa baru online.')
@section('canonical_url', route('home'))

@push('meta')
@php
$pmbStructuredData = [
'@context' => 'https://schema.org',
'@graph' => [
[
'@type' => 'CollegeOrUniversity',
'@id' => route('home').'#university',
'name' => 'Universitas (UK) Cipta Wacana',
'url' => route('home'),
'logo' => asset('logo.png'),
'description' => 'Informasi Penerimaan Mahasiswa Baru Universitas (UK) Cipta Wacana, termasuk jadwal, jalur pendaftaran, persyaratan, dan proses seleksi.',
'sameAs' => ['https://cwcu.ac.id/'],
],
[
'@type' => 'WebSite',
'@id' => route('home').'#website',
'url' => route('home'),
'name' => 'PMB Universitas (UK) Cipta Wacana',
'inLanguage' => 'id-ID',
'publisher' => ['@id' => route('home').'#university'],
],
],
];
@endphp
<script type="application/ld+json">
{{ json_encode($pmbStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}
</script>
@endpush

@push('styles')
<style>
    :root {
        --cwcu-red: #d71920;
        --cwcu-deep: #8d1118;
        --cwcu-ink: #0f172a;
        --cwcu-muted: #334155;
        --cwcu-soft: #fff7f6;
    }

    body {
        color: var(--cwcu-ink);
        background: #fff;
        font-size: 1rem;
    }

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
        color: var(--cwcu-muted);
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
        color: var(--cwcu-muted);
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
        padding: 1.05rem 1.15rem;
        border: 1px solid #f1e3e1;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 10px 26px rgba(15, 23, 42, .05);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .pmb-trust-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(215, 25, 32, .1);
    }

    .pmb-trust-icon {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border-radius: .85rem;
        background: linear-gradient(135deg, #fff0ee, #ffe0dc);
        color: var(--cwcu-red);
        font-size: 1.35rem;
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
        color: #1e293b;
        background: #fff;
    }

    .pmb-cta {
        position: relative;
        overflow: hidden;
        padding: clamp(1.5rem, 4vw, 2.7rem);
        border-radius: 1.3rem;
        background: linear-gradient(110deg, #94121a, #df2529);
        color: #fff;
    }

    .pmb-cta h2 {
        color: #fff;
        font-weight: 800;
    }

    .pmb-cta p {
        color: rgba(255, 255, 255, .8);
    }

    .pmb-public-footer {
        padding: 2rem 0;
        border-top: 1px solid #eee;
        color: var(--cwcu-muted);
        font-size: .82rem;
    }

    .pmb-footer-logo {
        width: 48px;
        height: 48px;
        object-fit: contain;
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
                                <img src="{{ $slider->imageUrl() }}" class="pmb-slider-img" alt="{{ $slider->title ?: 'Banner PMB Universitas (UK) Cipta Wacana' }}">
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
                <span class="pmb-hero-kicker"><i class="ti ti-sparkles"></i> Penerimaan Mahasiswa Baru</span>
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
                        <span class="pmb-trust-icon"><i class="ti ti-device-desktop-check"></i></span>
                        <div>
                            <div class="fw-bold text-dark">Daftar 100% Online</div>
                            <div class="small text-secondary">Praktis dari rumah tanpa antre</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3" data-reveal>
                    <div class="pmb-trust-item">
                        <span class="pmb-trust-icon"><i class="ti ti-percentage"></i></span>
                        <div>
                            <div class="fw-bold text-dark">Bisa Diangsur</div>
                            <div class="small text-secondary">Awal 50%, lunas saat diterima</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3" data-reveal>
                    <div class="pmb-trust-item">
                        <span class="pmb-trust-icon"><i class="ti ti-receipt"></i></span>
                        <div>
                            <div class="fw-bold text-dark">Kwitansi Otomatis</div>
                            <div class="small text-secondary">Bukti pembayaran tercatat rapi</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3" data-reveal>
                    <div class="pmb-trust-item">
                        <span class="pmb-trust-icon"><i class="ti ti-brand-whatsapp"></i></span>
                        <div>
                            <div class="fw-bold text-dark">Didampingi Admin</div>
                            <div class="small text-secondary">Konsultasi cepat via WhatsApp</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pmb-section pmb-welcome pmb-section-ornament" id="tentang">
        <span class="pmb-ornament-orb pmb-ornament-orb-1" aria-hidden="true"></span>
        <span class="pmb-ornament-orb pmb-ornament-orb-2" aria-hidden="true"></span>
        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center g-4 g-lg-5" data-reveal>
                <div class="col-12 col-lg-5">
                    <div class="pmb-welcome-art"><img src="https://cwcu.ac.id/theme/assets/img/logo2.png" alt="Lambang Universitas (UK) Cipta Wacana"></div>
                </div>
                <div class="col-12 col-lg-7 pmb-welcome-copy">
                    <span class="pmb-section-heading eyebrow text-start d-block mb-2">SELAMAT DATANG</span>
                    <h2>Mulai perjalanan akademik Anda bersama Cipta Wacana</h2>
                    <p>Portal PMB membantu calon mahasiswa menjalani setiap tahap dalam satu tempat: melengkapi biodata, memilih periode dan jalur yang tersedia, mengirim dokumen, serta memantau proses seleksi.</p>
                    <a class="btn btn-cwcu rounded-pill px-4" href="{{ $startUrl }}">Jelajahi pendaftaran <i class="ti ti-arrow-up-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="pmb-section" id="alur">
        <div class="container">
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

    <section class="pmb-section pmb-section-ornament pmb-ornament-dots" id="prodi">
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
                                <h3 class="h5 fw-bold mb-1">{{ $program->nama_prodi }}</h3>
                                <div class="small text-muted mb-3">Kode Prodi: <code>{{ $program->kode_prodi }}</code></div>
                                <a class="btn btn-sm btn-outline-danger rounded-pill mt-auto align-self-start px-3" href="{{ $startUrl }}">
                                    Daftar Prodi Ini <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-light border text-center text-muted mb-0">Daftar program studi sedang disiapkan oleh Admin PMB.</div>
            @endif
        </div>
    </section>


    <section class="pb-5">
        <div class="container">
            <div class="pmb-section-heading"><span class="eyebrow">LAYANAN PMB</span>
                <h2>Informasi penting dalam satu portal</h2>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <article class="pmb-help-card"><i class="icon ti ti-file-description"></i>
                        <h3>Persyaratan berkas</h3>
                        <p>Periksa dokumen yang diminta dan status verifikasinya melalui akun pendaftaran.</p>
                    </article>
                </div>
                <div class="col-12 col-md-4">
                    <article class="pmb-help-card"><i class="icon ti ti-credit-card"></i>
                        <h3>Pembayaran</h3>
                        <p>Kirim bukti pembayaran dan tunggu verifikasi dari petugas PMB.</p>
                    </article>
                </div>
                <div class="col-12 col-md-4">
                    <article class="pmb-help-card"><i class="icon ti ti-bell-ringing"></i>
                        <h3>Status seleksi</h3>
                        <p>Pantau perkembangan pendaftaran dan informasi tahapan berikutnya.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5" id="tutorial">
        <div class="container">
            <div class="pmb-section-heading">
                <span class="eyebrow">PANDUAN &amp; TUTORIAL</span>
                <h2>{{ auth()->check() ? 'Petunjuk Penggunaan Berdasarkan Peran' : 'Panduan Pendaftaran Calon Mahasiswa' }}</h2>
                <p>{{ auth()->check() ? 'Panduan langkah demi langkah menjalankan sistem PMB untuk masing-masing peran pengguna.' : 'Panduan lengkap langkah demi langkah pendaftaran online untuk calon mahasiswa baru.' }}</p>
            </div>
            <div class="row g-3 @guest justify-content-center @endguest">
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
                @auth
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
                @endauth
            </div>
            <div class="text-center mt-4">
                <a href="{{ auth()->check() ? route('tutorial.index') : route('tutorial.show', ['role' => 'calon-mahasiswa']) }}" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-semibold">
                    <i class="ti ti-layout-grid me-1"></i> {{ auth()->check() ? 'Buka Halaman Pusat Panduan Lengkap' : 'Buka Panduan Calon Mahasiswa' }}
                </a>
            </div>
        </div>
    </section>

    <section class="pmb-section pmb-section-ornament pmb-ornament-dots" id="faq">
        <span class="pmb-ornament-orb pmb-ornament-orb-2" aria-hidden="true"></span>
        <div class="container position-relative" style="z-index: 1;" data-reveal>
            <div class="pmb-section-heading">
                <span class="eyebrow">TANYA JAWAB</span>
                <h2>Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <p>Jawaban cepat seputar pendaftaran online, pembayaran angsuran, berkas, dan seleksi.</p>
            </div>
            <?php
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
                ];
            ?>
            <div class="accordion pmb-faq-accordion mx-auto" id="pmbFaqAccordion" style="max-width: 860px;">
                @foreach($faqItems as $idx => $faq)
                    <div class="accordion-item shadow-xs">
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
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="pmb-cta d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h2 class="h3 mb-2">Siap memulai langkah Anda?</h2>
                    <p class="mb-0">Masuk ke portal dan lihat informasi penerimaan yang sedang dibuka.</p>
                </div><a class="btn btn-light btn-lg rounded-pill fw-semibold flex-shrink-0" href="{{ $startUrl }}">{{ auth()->check() ? 'Lanjutkan pendaftaran' : 'Masuk / Daftar' }} <i class="ti ti-arrow-up-right ms-1"></i></a>
            </div>
        </div>
    </section>
</main>

<footer class="pmb-public-footer">
    <div class="container d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2"><img class="pmb-footer-logo" src="{{ asset('logo.png') }}" alt=""><span>Portal Penerimaan Mahasiswa Baru<br><strong>Universitas (UK) Cipta Wacana</strong></span></div><span>Jl. Karel Satsuit Tubun No. 28A, Malang</span>
    </div>
</footer>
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

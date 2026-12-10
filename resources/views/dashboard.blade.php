<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MBG | Sistem Informasi Makan Bergizi Gratis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --emerald: #087653;
            --green: #087653;
            --dark: #064e3b;
            --deep: #064e3b;
            --gold: #d6ad55;
            --mint-bg: #edf7f1;
            --cream: #edf7f1;
            --text: #243b32;
            --muted: #6c8077;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; max-width: 100%; overflow-x: hidden; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #edf7f1, #f8faf9);
            color: var(--text);
            max-width: 100%;
            overflow-x: hidden;
        }

        a { text-decoration: none; }

        .gold-line {
            width: 55px;
            height: 4px;
            background: var(--gold);
            border-radius: 5px;
        }

        /* HERO VIDEO */
        .hero {
            min-height: min(900px, 100svh);
            position: relative;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            color: #ffffff;
            background: var(--dark) url("{{ asset('images/galeri/galeri-mbg.png') }}") center/cover no-repeat;
            isolation: isolate;
        }

        .hero-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            z-index: 0;
            filter: brightness(1.22) saturate(1.06) contrast(1.02);
            transform: none;
            image-rendering: auto;
            backface-visibility: hidden;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(90deg, rgba(6, 78, 59, .28) 0%, rgba(8, 118, 83, .12) 48%, rgba(6, 78, 59, .02) 100%),
                linear-gradient(0deg, rgba(6, 78, 59, .16), transparent 50%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* NAVBAR */
        .navbar-custom {
            margin: 18px clamp(14px, 4.5%, 70px) 0;
            padding: 15px clamp(16px, 2vw, 24px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 18px;
            background: rgba(6, 78, 59, .45);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 10px 30px rgba(6, 78, 59, .15);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
            transition: transform .25s ease;
        }

        .brand:hover { transform: translateY(-2px); color: #ffffff; }

        .brand-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, #f0d494, var(--gold));
            color: var(--dark);
            border-radius: 14px;
            font-size: 22px;
            box-shadow: 0 8px 20px rgba(214, 173, 85, .28);
        }

        .brand strong {
            display: block;
            font-size: 16px;
            letter-spacing: .6px;
        }

        .brand small {
            display: block;
            color: rgba(255, 255, 255, .74);
            font-size: 9px;
            letter-spacing: 1.5px;
            margin-top: 3px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: clamp(10px, 1.3vw, 20px);
        }

        .nav-menu a:not(.nav-cta):not(.nav-login) {
            position: relative;
            padding: 8px 0;
            color: rgba(255, 255, 255, .9);
            font-size: 12px;
            font-weight: 600;
            transition: color .25s ease;
        }

        .nav-menu a:not(.nav-cta):not(.nav-login)::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width .25s ease;
        }

        .nav-menu a:not(.nav-cta):not(.nav-login):hover { color: var(--gold); }
        .nav-menu a:not(.nav-cta):not(.nav-login):hover::after { width: 100%; }

        .nav-login {
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, .45);
            background: rgba(255, 255, 255, .1);
            padding: 9px 15px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            transition: all .25s ease;
        }

        .nav-login:hover {
            background: #ffffff;
            color: var(--dark) !important;
        }

        .nav-cta {
            background: linear-gradient(135deg, #ebd091, var(--gold));
            color: var(--dark) !important;
            padding: 11px 19px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 8px 22px rgba(214, 173, 85, .25);
            transition: all .25s ease;
        }

        .nav-cta:hover {
            background: #ffffff;
            transform: translateY(-2px);
        }

        /* HERO TEXT */
        .hero-inner {
            flex: 1;
            display: flex;
            align-items: center;
            padding: clamp(54px, 8vh, 100px) clamp(22px, 8vw, 120px) 105px;
        }

        .hero-copy {
            max-width: 780px;
            animation: appear 1s ease both;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 15px;
            border: 1px solid rgba(214, 173, 85, .5);
            border-radius: 999px;
            background: rgba(6, 78, 59, .38);
            backdrop-filter: blur(8px);
            color: var(--gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .eyebrow::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gold);
        }

        .hero h1 {
            font-size: clamp(40px, 6vw, 76px);
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -2px;
            margin: 0 0 22px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, .35);
        }

        .hero h1 span { color: #f2d493; }

        .hero-description {
            max-width: 620px;
            color: rgba(255, 255, 255, .92);
            font-size: clamp(14px, 1.2vw, 16px);
            line-height: 1.85;
            margin-bottom: 30px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, .45);
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .btn-gold {
            background: linear-gradient(135deg, #ebd091, var(--gold));
            color: var(--dark);
            border: 1px solid var(--gold);
            border-radius: 999px;
            padding: 14px 24px;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 10px 26px rgba(0, 0, 0, .18);
            transition: all .25s ease;
        }

        .btn-gold:hover {
            background: #ffffff;
            border-color: #ffffff;
            color: var(--dark);
            transform: translateY(-3px);
        }

        .btn-outline-light-custom {
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, .55);
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(6px);
            border-radius: 999px;
            padding: 14px 23px;
            font-size: 13px;
            font-weight: 700;
            transition: all .25s ease;
        }

        .btn-outline-light-custom:hover {
            background: #ffffff;
            color: var(--dark);
        }

        .hero-bottom {
            position: relative;
            z-index: 3;
            margin: 0 clamp(14px, 4.5%, 70px) 20px;
            padding: 12px 18px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 14px;
            background: rgba(6, 78, 59, .42);
            backdrop-filter: blur(8px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: rgba(255, 255, 255, .82);
            font-size: 10px;
            letter-spacing: 1.2px;
        }

        .sound-button {
            background: rgba(255, 255, 255, .14);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, .32);
            border-radius: 999px;
            padding: 9px 15px;
            font-size: 11px;
            cursor: pointer;
            transition: background .2s ease;
        }

        .sound-button:hover { background: rgba(255, 255, 255, .25); }

        .scroll-indicator {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .scroll-indicator i { color: var(--gold); }

        /* GENERAL SECTIONS */
        .section {
            padding: clamp(60px, 7vw, 96px) clamp(18px, 6vw, 90px);
            position: relative;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--emerald);
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-label::before {
            content: '';
            width: 24px;
            height: 2px;
            background: var(--gold);
        }

        .section-title {
            font-weight: 800;
            font-size: clamp(26px, 3.2vw, 40px);
            letter-spacing: -1px;
            color: var(--dark);
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 13.5px;
            line-height: 1.8;
            max-width: 720px;
        }

        /* STATS & CARDS */
        .stats-section {
            background: linear-gradient(180deg, #edf7f1 0%, #f8faf9 100%);
        }

        .stat-card, .content-card, .info-panel, .process-step, .faq-item {
            background: rgba(255, 255, 255, .95);
            border: 1px solid rgba(8, 118, 83, .10);
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(15, 65, 45, .07);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .stat-card {
            height: 100%;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--emerald), var(--gold));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(214, 173, 85, .55);
            box-shadow: 0 15px 35px rgba(15, 65, 45, .12);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .stat-card h3 {
            font-size: clamp(26px, 2.8vw, 34px);
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 5px;
            font-variant-numeric: tabular-nums;
        }

        .stat-card p {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            margin: 0;
        }

        .green { background: #e5f4eb; color: var(--emerald); }
        .blue { background: #e8f1fb; color: #2b6cb0; }
        .orange { background: #fbf2df; color: #b88a2d; }
        .purple { background: #edf6f0; color: var(--dark); }

        /* INFORMASI & ALUR */
        .info-section {
            background: #ffffff;
        }

        .info-panel {
            height: 100%;
            padding: 28px;
        }

        .info-panel:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(15, 65, 45, .11);
        }

        .info-panel h5 {
            font-size: 15px;
            font-weight: 800;
            color: var(--dark);
            margin: 16px 0 9px;
        }

        .info-panel p {
            color: var(--muted);
            font-size: 12.5px;
            line-height: 1.85;
            margin: 0;
        }

        .info-number {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: var(--emerald);
            background: #e5f4eb;
            font-weight: 800;
            font-size: 14px;
        }

        .process-section {
            background: linear-gradient(135deg, #edf7f1, #f8faf9);
        }

        .process-step {
            height: 100%;
            padding: 26px;
        }

        .process-step:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(15, 65, 45, .11);
        }

        .process-step .step-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            color: #ffffff;
            background: linear-gradient(120deg, var(--dark), var(--emerald));
            font-size: 22px;
            margin-bottom: 18px;
        }

        .process-step h5 {
            font-size: 14px;
            font-weight: 800;
            color: var(--dark);
        }

        .process-step p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        /* HIGHLIGHT / MANFAAT */
        .highlight-section {
            color: #ffffff;
            background: linear-gradient(120deg, var(--dark), var(--emerald), #10956b);
            position: relative;
            overflow: hidden;
        }

        .highlight-section::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            right: -90px;
            top: -120px;
            border: 45px solid rgba(255, 255, 255, .06);
            border-radius: 50%;
            pointer-events: none;
        }

        .highlight-section .section-label { color: var(--gold); }
        .highlight-section .section-title { color: #ffffff; }
        .highlight-section .section-subtitle { color: rgba(255, 255, 255, .82); }

        .highlight-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            margin-top: 20px;
        }

        .highlight-item i { color: var(--gold); font-size: 21px; }
        .highlight-item strong { display: block; font-size: 13.5px; margin-bottom: 4px; }
        .highlight-item span { color: rgba(255, 255, 255, .78); font-size: 12px; line-height: 1.75; }

        /* FAQ */
        .faq-section { background: #ffffff; }
        .faq-item { height: 100%; padding: 22px; }
        .faq-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(15, 65, 45, .10);
        }
        .faq-item h6 { font-size: 13.5px; font-weight: 800; color: var(--dark); margin-bottom: 8px; }
        .faq-item p { color: var(--muted); font-size: 12px; line-height: 1.8; margin: 0; }

        /* FEATURES & HORIZONTAL SLIDER */
        .features-section {
            background: linear-gradient(180deg, #edf7f1 0%, #f8faf9 100%);
            overflow: hidden;
        }

        .feature-guide {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-top: 10px;
            padding: 9px 15px;
            border: 1px solid rgba(8, 118, 83, .14);
            border-radius: 999px;
            background: #ffffff;
            color: var(--text);
            font-size: 12px;
            box-shadow: 0 6px 20px rgba(15, 65, 45, .05);
        }

        .feature-guide i { color: #b88a2d; }

        .feature-slider-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 22px 0 16px;
        }

        .feature-slider-note { color: var(--muted); font-size: .9rem; }
        .feature-slider-note i { color: #b88a2d; margin-right: 7px; }

        .feature-slider-arrows { display: flex; gap: 9px; flex-shrink: 0; }

        .feature-slide-btn {
            width: 44px;
            height: 44px;
            border: 1px solid rgba(8, 118, 83, .2);
            border-radius: 50%;
            background: #ffffff;
            color: var(--emerald);
            box-shadow: 0 8px 20px rgba(15, 65, 45, .08);
            transition: all .2s ease;
        }

        .feature-slide-btn:hover {
            background: var(--emerald);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .feature-slider {
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: none;
            padding: 4px 2px 22px;
            max-width: 100%;
        }

        .feature-slider::-webkit-scrollbar { display: none; }
        .feature-slider-track { display: flex; gap: 18px; align-items: stretch; }
        .feature-slide { flex: 0 0 calc((100% - 36px) / 3); min-width: 270px; scroll-snap-align: start; display: flex; }

        .feature-card {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            width: 100%;
            min-height: 240px;
            padding: 25px 24px 20px;
            background: rgba(255, 255, 255, .96);
            border: 1px solid rgba(8, 118, 83, .10);
            border-radius: 20px;
            color: var(--text);
            box-shadow: 0 10px 30px rgba(15, 65, 45, .07);
            position: relative;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: var(--gold);
            box-shadow: 0 18px 36px rgba(15, 65, 45, .12);
            color: var(--dark);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: #e5f4eb;
            color: var(--emerald);
            font-size: 22px;
            margin-bottom: 18px;
        }

        .feature-card h6 {
            font-weight: 800;
            font-size: 15px;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.75;
            margin: 0 0 18px;
            flex: 1;
        }

        .feature-open {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 10px;
            background: #edf6f0;
            color: var(--emerald);
            font-size: 11px;
            font-weight: 800;
            transition: background .2s, color .2s;
        }

        .feature-card:hover .feature-open {
            background: var(--emerald);
            color: #ffffff;
        }

        .feature-arrow {
            position: absolute;
            top: 22px;
            right: 22px;
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #edf6f0;
            color: var(--emerald);
        }

        /* ABOUT & GALERI */
        .about-section {
            background: linear-gradient(120deg, var(--dark), var(--emerald));
            color: #ffffff;
            padding: 75px 7%;
        }

        .about-section .section-label { color: var(--gold); }
        .about-section .section-title { color: #ffffff; }
        .about-section .section-subtitle { color: rgba(255, 255, 255, .82); }

        .about-icon {
            width: 96px;
            height: 96px;
            display: grid;
            place-items: center;
            margin: auto;
            border-radius: 26px;
            background: rgba(255, 255, 255, .12);
            color: var(--gold);
            font-size: 46px;
        }

        .gallery-placeholder {
            min-height: 260px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #edf6f0;
            color: var(--emerald);
        }

        .gallery-placeholder i { font-size: 38px; }
        #galeri img { display: block; max-height: 560px; }

        /* FOOTER */
        footer {
            background: var(--dark);
            color: rgba(255, 255, 255, .72);
            padding: 36px 7%;
            font-size: 12px;
            text-align: center;
            border-top: 3px solid var(--gold);
            line-height: 1.9;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
            margin: 14px 0;
        }

        .footer-links a { color: rgba(255, 255, 255, .82); transition: color .2s ease; }
        .footer-links a:hover { color: var(--gold); }

        /* MOBILE */
        .mobile-menu-button {
            display: none;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .45);
            color: #ffffff;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 20px;
        }

        a:focus-visible, button:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 3px;
        }

        @keyframes appear {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 991.98px) {
            .feature-slide { flex-basis: calc((100% - 18px) / 2); }
            .mobile-menu-button { display: block; }
            .nav-menu {
                display: none;
                position: absolute;
                top: calc(100% + 10px);
                left: 0;
                right: 0;
                padding: 16px;
                border-radius: 16px;
                background: var(--dark);
                border: 1px solid rgba(255, 255, 255, .16);
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
                z-index: 20;
                box-shadow: 0 18px 40px rgba(6, 78, 59, .28);
            }
            .nav-menu.show { display: flex; }
            .nav-menu a, .nav-menu button { padding: 10px 12px !important; font-size: 13px; }
        }

        @media (max-width: 575.98px) {
            .hero-inner { padding: 56px 22px 100px; }
            .hero-actions { flex-direction: column; align-items: stretch; max-width: 320px; }
            .hero-actions a { text-align: center; }
            .hero-bottom { margin: 0 12px 14px; padding: 10px 12px; gap: 8px; }
            .scroll-indicator { display: none; }
            .section { padding: 56px 18px; }
            .feature-slide { flex-basis: 88%; min-width: 245px; }
            .feature-slider-toolbar { align-items: flex-start; }
            .feature-slider-note { max-width: 230px; font-size: .82rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>

<body>

@php
    $jumlahSekolah = $jumlahSekolah ?? (\Illuminate\Support\Facades\Schema::hasTable('sekolahs') ? \Illuminate\Support\Facades\DB::table('sekolahs')->count() : 0);
    $jumlahPenerima = $jumlahPenerima ?? (\Illuminate\Support\Facades\Schema::hasTable('penerimas') ? \Illuminate\Support\Facades\DB::table('penerimas')->count() : 0);
    $jumlahMenu = $jumlahMenu ?? (\Illuminate\Support\Facades\Schema::hasTable('menu_makanans') ? \Illuminate\Support\Facades\DB::table('menu_makanans')->count() : 0);
    $jumlahJadwal = $jumlahJadwal ?? (\Illuminate\Support\Facades\Schema::hasTable('jadwal_distribusis') ? \Illuminate\Support\Facades\DB::table('jadwal_distribusis')->count() : 0);

    $jumlahPenyaluran = $jumlahPenyaluran ?? (\Illuminate\Support\Facades\Schema::hasTable('penyalurans') ? \Illuminate\Support\Facades\DB::table('penyalurans')->count() : 0);
    $totalPorsi = $totalPorsi ?? (\Illuminate\Support\Facades\Schema::hasTable('penyalurans') ? \Illuminate\Support\Facades\DB::table('penyalurans')->sum('jumlah_disalurkan') : 0);
    $penyaluranSelesai = $penyaluranSelesai ?? (\Illuminate\Support\Facades\Schema::hasTable('penyalurans') ? \Illuminate\Support\Facades\DB::table('penyalurans')->where('status', 'Selesai')->count() : 0);
    $penyaluranProses = $penyaluranProses ?? (\Illuminate\Support\Facades\Schema::hasTable('penyalurans') ? \Illuminate\Support\Facades\DB::table('penyalurans')->where('status', 'Dalam Proses')->count() : 0);
    $penyaluranTertunda = $penyaluranTertunda ?? (\Illuminate\Support\Facades\Schema::hasTable('penyalurans') ? \Illuminate\Support\Facades\DB::table('penyalurans')->where('status', 'Tertunda')->count() : 0);
@endphp

<!-- HERO VIDEO -->
<section class="hero" id="beranda">

    <video class="hero-video"
           id="heroVideo"
           autoplay
           muted
           loop
           playsinline
           preload="metadata"
           poster="{{ asset('images/galeri/galeri-mbg.png') }}">
        <source src="{{ asset('videos/video-mbg.mp4') }}" type="video/mp4">
        Browser Anda tidak mendukung video.
    </video>

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <!-- NAVIGATION -->
        <nav class="navbar-custom">

            <a href="{{ url('/') }}" class="brand">
                <div class="brand-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <div>
                    <strong>MBG INDONESIA</strong>
                    <small>INFORMATION MANAGEMENT SYSTEM</small>
                </div>
            </a>

            <button class="mobile-menu-button" onclick="toggleMenu()" aria-label="Buka menu navigasi">
                <i class="bi bi-list"></i>
            </button>

            <div class="nav-menu" id="navMenu">
                <a href="#beranda">Beranda</a>
                <a href="#statistik">Statistik</a>
                <a href="#fitur">Manajemen</a>
                <a href="#alur">Alur Program</a>
                <a href="#tentang">Tentang MBG</a>
                <a href="{{ url('/system-management') }}">System Management</a>

                @auth
                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="nav-login">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-login">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                @endauth

                <a href="{{ url('/sekolah') }}" class="nav-cta">
                    Buka Sistem <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

        </nav>

        <!-- HERO TEXT -->
        <div class="hero-inner">
            <div class="hero-copy">

                <div class="eyebrow">
                    Program Makan Bergizi Gratis
                </div>

                <h1>
                    Mewujudkan Generasi
                    <span>Sehat, Cerdas, dan Berkualitas.</span>
                </h1>

                <p class="hero-description">
                    Mendukung masa depan Indonesia melalui pemenuhan gizi
                    yang lebih baik. Kelola informasi sekolah, penerima
                    manfaat, menu makanan, jadwal distribusi, dan penyaluran
                    MBG melalui satu sistem informasi terintegrasi.
                </p>

                <div class="hero-actions">
                    <a href="#statistik" class="btn-gold">
                        Jelajahi Sistem <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                    <a href="{{ url('/system-management') }}" class="btn-outline-light-custom">
                        System Management
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="btn-outline-light-custom">
                            Login Petugas
                        </a>
                    @endguest
                </div>

            </div>
        </div>

    </div>

    <!-- VIDEO CONTROLS -->
    <div class="hero-bottom">
        <div>
            <i class="bi bi-play-circle me-2"></i>
            PROGRAM MAKAN BERGIZI GRATIS
        </div>

        <div class="scroll-indicator">
            <span>GULIR UNTUK MENJELAJAHI</span>
            <i class="bi bi-arrow-down"></i>
        </div>

        <button class="sound-button" id="soundButton" onclick="toggleSound()">
            <i class="bi bi-volume-mute-fill me-1"></i>
            Aktifkan Suara
        </button>
    </div>

</section>

<!-- STATISTICS -->
<section class="section stats-section" id="statistik">

    <div class="mb-4">
        <div class="gold-line mb-3"></div>
        <div class="section-label">Dashboard Overview</div>
        <h2 class="section-title">Ringkasan Data Program</h2>
        <p class="section-subtitle">
            Pantau data dan informasi yang tercatat dalam sistem MBG.
        </p>
    </div>

    <div class="row g-3">

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-buildings"></i>
                </div>
                <h3>{{ number_format($jumlahSekolah) }}</h3>
                <p>Total Sekolah</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-people"></i>
                </div>
                <h3>{{ number_format($jumlahPenerima) }}</h3>
                <p>Total Penerima MBG</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-egg-fried"></i>
                </div>
                <h3>{{ number_format($jumlahMenu) }}</h3>
                <p>Menu Makanan</p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h3>{{ number_format($jumlahJadwal) }}</h3>
                <p>Jadwal Distribusi</p>
            </div>
        </div>

    </div>

    <!-- RINGKASAN PENYALURAN -->
    <div class="row g-3 mt-2">
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon green"><i class="bi bi-truck"></i></div>
                <h3>{{ number_format($jumlahPenyaluran) }}</h3><p>Total Penyaluran</p>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon blue"><i class="bi bi-basket"></i></div>
                <h3>{{ number_format($totalPorsi) }}</h3><p>Total Porsi Disalurkan</p>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
                <h3>{{ number_format($penyaluranSelesai) }}</h3><p>Penyaluran Selesai</p>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon orange"><i class="bi bi-clock-history"></i></div>
                <h3>{{ number_format($penyaluranProses) }}</h3><p>Dalam Proses</p>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon purple"><i class="bi bi-exclamation-circle"></i></div>
                <h3>{{ number_format($penyaluranTertunda) }}</h3><p>Tertunda</p>
            </div>
        </div>
    </div>

    <!-- GRAFIK STATISTIK MBG -->
    <div class="row g-4 mt-4">

        <div class="col-lg-7">
            <div class="stat-card h-100 p-4">
                <h5 class="fw-bold mb-1" style="color: var(--dark);">Statistik Data Program</h5>
                <p class="text-muted small">Ringkasan jumlah data dalam sistem MBG.</p>
                <div style="height:300px; position:relative;">
                    <canvas id="grafikProgram"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="stat-card h-100 p-4">
                <h5 class="fw-bold mb-1" style="color: var(--dark);">Status Penyaluran MBG</h5>
                <p class="text-muted small">Perbandingan status penyaluran makanan.</p>
                <div style="height:300px; position:relative;">
                    <canvas id="grafikPenyaluran"></canvas>
                </div>
            </div>
        </div>

    </div>

</section>

<!-- INFORMASI PROGRAM -->
<section class="section info-section" id="informasi">
    <div class="mb-4">
        <div class="gold-line mb-3"></div>
        <div class="section-label">Mengenal Program</div>
        <h2 class="section-title">Informasi Program Makan Bergizi Gratis</h2>
        <p class="section-subtitle">Kenali tujuan program dan bagaimana sistem ini membantu pencatatan, pengelolaan, pemantauan, serta evaluasi kegiatan MBG.</p>
    </div>
    <div class="row g-3">
        <div class="col-md-6 col-lg-3"><div class="info-panel h-100">
            <div class="info-number">01</div><h5>Tujuan Program</h5>
            <p>Mendukung pemenuhan kebutuhan gizi penerima manfaat, terutama peserta didik, melalui penyediaan makanan yang dikelola secara terencana.</p>
        </div></div>
        <div class="col-md-6 col-lg-3"><div class="info-panel h-100">
            <div class="info-number">02</div><h5>Sasaran Penerima</h5>
            <p>Data penerima dicatat berdasarkan sekolah dan informasi peserta didik agar jumlah penerima dapat dipantau dan diperbarui oleh pengelola.</p>
        </div></div>
        <div class="col-md-6 col-lg-3"><div class="info-panel h-100">
            <div class="info-number">03</div><h5>Pengelolaan Menu</h5>
            <p>Informasi menu makanan disusun dalam modul tersendiri sehingga pengelola dapat melihat daftar menu yang digunakan dalam perencanaan distribusi.</p>
        </div></div>
        <div class="col-md-6 col-lg-3"><div class="info-panel h-100">
            <div class="info-number">04</div><h5>Distribusi Terpantau</h5>
            <p>Jadwal dan catatan penyaluran membantu pengelola memantau pelaksanaan distribusi serta memperbarui status setiap kegiatan.</p>
        </div></div>
    </div>
    <div class="row g-3 mt-1">
        <div class="col-md-6"><div class="info-panel h-100">
            <div class="info-number"><i class="bi bi-database-check"></i></div><h5>Satu Sistem Informasi</h5>
            <p>Modul sekolah, penerima, menu makanan, jadwal, dan penyaluran saling mendukung sehingga data administrasi dapat dikelola dari satu aplikasi.</p>
        </div></div>
        <div class="col-md-6"><div class="info-panel h-100">
            <div class="info-number"><i class="bi bi-clipboard-data"></i></div><h5>Monitoring dan Evaluasi</h5>
            <p>Ringkasan dashboard dan laporan membantu pengelola meninjau data yang telah dicatat, menemukan status yang perlu diperhatikan, dan melakukan evaluasi administrasi.</p>
        </div></div>
    </div>
</section>

<!-- ALUR PROGRAM -->
<section class="section process-section" id="alur">
    <div class="mb-4">
        <div class="gold-line mb-3"></div>
        <div class="section-label">Tahapan Pengelolaan</div>
        <h2 class="section-title">Alur Pengelolaan Data MBG</h2>
        <p class="section-subtitle">Ikuti tahapan pencatatan dari pendataan awal hingga penyusunan laporan.</p>
    </div>
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="process-step h-100">
            <div class="step-icon"><i class="bi bi-buildings"></i></div><h5>1. Pendataan Sekolah</h5>
            <p>Masukkan identitas sekolah, alamat, dan informasi pendukung sebagai dasar pengelolaan data penerima manfaat.</p>
        </div></div>
        <div class="col-6 col-lg-3"><div class="process-step h-100">
            <div class="step-icon"><i class="bi bi-people"></i></div><h5>2. Data Penerima</h5>
            <p>Catat peserta didik penerima manfaat dan hubungkan dengan data sekolah agar informasi penerima lebih tertata.</p>
        </div></div>
        <div class="col-6 col-lg-3"><div class="process-step h-100">
            <div class="step-icon"><i class="bi bi-egg-fried"></i></div><h5>3. Persiapan Menu</h5>
            <p>Kelola daftar menu makanan sebagai referensi dalam penyusunan jadwal distribusi program.</p>
        </div></div>
        <div class="col-6 col-lg-3"><div class="process-step h-100">
            <div class="step-icon"><i class="bi bi-calendar-week"></i></div><h5>4. Jadwal Distribusi</h5>
            <p>Tentukan jadwal distribusi dan data terkait agar rencana penyaluran dapat diperiksa kembali.</p>
        </div></div>
        <div class="col-6 col-lg-3"><div class="process-step h-100">
            <div class="step-icon"><i class="bi bi-truck"></i></div><h5>5. Pencatatan Penyaluran</h5>
            <p>Catat pelaksanaan penyaluran, jumlah porsi, dan status kegiatan sesuai informasi yang dimasukkan pengelola.</p>
        </div></div>
        <div class="col-6 col-lg-3"><div class="process-step h-100">
            <div class="step-icon"><i class="bi bi-graph-up"></i></div><h5>6. Pemantauan</h5>
            <p>Periksa ringkasan statistik dan status penyaluran untuk mengetahui perkembangan data yang tercatat.</p>
        </div></div>
        <div class="col-6 col-lg-3"><div class="process-step h-100">
            <div class="step-icon"><i class="bi bi-file-earmark-bar-graph"></i></div><h5>7. Laporan</h5>
            <p>Gunakan halaman laporan untuk meninjau rekap penyaluran berdasarkan rentang tanggal dan status.</p>
        </div></div>
        <div class="col-6 col-lg-3"><div class="process-step h-100">
            <div class="step-icon"><i class="bi bi-check2-circle"></i></div><h5>8. Evaluasi Data</h5>
            <p>Tinjau kembali kelengkapan pencatatan dan perbarui informasi jika ditemukan data yang perlu diperbaiki.</p>
        </div></div>
    </div>
</section>

<!-- MANFAAT DAN TRANSPARANSI -->
<section class="section highlight-section" id="manfaat">
    <div class="row align-items-start g-5">
        <div class="col-lg-5">
            <div class="section-label">Pengelolaan yang Terarah</div>
            <h2 class="section-title">Satu Platform untuk Pengelolaan MBG yang Lebih Tertata.</h2>
            <p class="section-subtitle">Sistem ini dirancang sebagai sarana administrasi dan monitoring. Kualitas informasi tetap bergantung pada ketepatan serta kelengkapan data yang dimasukkan oleh pengelola.</p>
        </div>
        <div class="col-lg-7">
            <div class="highlight-item"><i class="bi bi-diagram-3-fill"></i><div><strong>Data Saling Terhubung</strong><span>Data sekolah, penerima, menu, jadwal, dan penyaluran dikelola melalui modul yang saling berkaitan.</span></div></div>
            <div class="highlight-item"><i class="bi bi-speedometer2"></i><div><strong>Ringkasan Dashboard</strong><span>Angka statistik dan grafik memberikan gambaran cepat mengenai data yang tersimpan dalam aplikasi.</span></div></div>
            <div class="highlight-item"><i class="bi bi-calendar2-check"></i><div><strong>Pemantauan Jadwal dan Status</strong><span>Pengelola dapat memeriksa jadwal serta status penyaluran yang dicatat dalam sistem.</span></div></div>
            <div class="highlight-item"><i class="bi bi-search"></i><div><strong>Penelusuran Informasi</strong><span>Data yang tersusun dalam modul memudahkan pengelola membuka kembali informasi yang dibutuhkan.</span></div></div>
            <div class="highlight-item"><i class="bi bi-file-earmark-pdf-fill"></i><div><strong>Rekap dan Laporan</strong><span>Informasi penyaluran dapat ditinjau berdasarkan periode dan status untuk mendukung evaluasi administrasi.</span></div></div>
            <div class="highlight-item"><i class="bi bi-shield-check"></i><div><strong>Pencatatan yang Lebih Konsisten</strong><span>Penggunaan format data dan tahapan kerja yang teratur membantu mengurangi pencatatan yang tidak seragam.</span></div></div>
        </div>
    </div>
</section>

<!-- PERTANYAAN UMUM -->
<section class="section faq-section" id="faq">
    <div class="mb-4">
        <div class="gold-line mb-3"></div>
        <div class="section-label">Pusat Informasi</div>
        <h2 class="section-title">Pertanyaan Umum</h2>
        <p class="section-subtitle">Panduan singkat untuk memahami fungsi setiap bagian sistem informasi MBG.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6"><div class="faq-item"><h6>Apa fungsi sistem informasi MBG?</h6><p>Sistem membantu pengelola mencatat dan memantau data sekolah, penerima manfaat, menu makanan, jadwal distribusi, penyaluran, serta laporan dalam satu aplikasi.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Bagaimana cara memulai penggunaan sistem?</h6><p>Buka menu Data Sekolah untuk memeriksa atau memasukkan data sekolah. Setelah itu, lanjutkan dengan data penerima, menu makanan, dan jadwal distribusi.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Apa kegunaan Data Sekolah?</h6><p>Menu ini digunakan untuk menyimpan dan memperbarui identitas sekolah yang menjadi bagian dari pencatatan program.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Apa kegunaan Data Penerima MBG?</h6><p>Menu ini digunakan untuk mengelola informasi peserta didik penerima manfaat dan data sekolah yang berkaitan.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Di mana daftar menu makanan dikelola?</h6><p>Buka Menu Makanan untuk menambah, melihat, mengubah, atau menghapus data menu sesuai fungsi yang tersedia pada aplikasi.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Bagaimana mengatur jadwal distribusi?</h6><p>Gunakan menu Jadwal Distribusi untuk mencatat dan memperbarui informasi jadwal penyaluran makanan.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Bagaimana mengetahui status penyaluran?</h6><p>Buka Penyaluran MBG untuk melihat catatan penyaluran dan status yang dimasukkan, seperti Dalam Proses, Selesai, atau Tertunda.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Dari mana angka pada dashboard berasal?</h6><p>Angka ringkasan dihitung dari data yang tersimpan pada basis data aplikasi. Nilainya dapat berubah ketika data ditambahkan, diperbarui, atau dihapus.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Bagaimana melihat laporan penyaluran?</h6><p>Pilih Laporan Penyaluran untuk meninjau rekap berdasarkan rentang tanggal dan status, lalu gunakan fasilitas cetak jika diperlukan.</p></div></div>
        <div class="col-md-6"><div class="faq-item"><h6>Apakah data dashboard diperbarui otomatis?</h6><p>Ringkasan mengikuti data pada basis data saat halaman dashboard dimuat kembali. Pastikan data pada setiap modul telah diperbarui dengan benar.</p></div></div>
    </div>
</section>

<!-- MANAGEMENT FEATURES -->
<section class="section features-section" id="fitur">
    <div class="mb-4">
        <div class="gold-line mb-3"></div>
        <div class="section-label">System Management</div>
        <h2 class="section-title">Pusat Manajemen MBG</h2>
        <p class="section-subtitle">Pilih modul sesuai pekerjaan yang ingin dilakukan. Setiap kartu menjelaskan fungsi menu dan menyediakan akses langsung ke halaman pengelolaan.</p>
        <div class="feature-guide"><i class="bi bi-cursor-fill"></i> Pilih kartu atau tombol <strong>Buka fitur</strong> untuk masuk ke halaman yang dituju.</div>
    </div>
    <div class="feature-slider-toolbar">
        <div class="feature-slider-note"><i class="bi bi-hand-index-thumb"></i> Geser kartu atau gunakan tombol panah. Pilih satu fitur untuk membukanya.</div>
        <div class="feature-slider-arrows">
            <button type="button" class="feature-slide-btn" id="featurePrev" aria-label="Fitur sebelumnya"><i class="bi bi-arrow-left"></i></button>
            <button type="button" class="feature-slide-btn" id="featureNext" aria-label="Fitur berikutnya"><i class="bi bi-arrow-right"></i></button>
        </div>
    </div>
    <div class="feature-slider" id="featureSlider" tabindex="0" aria-label="Daftar fitur MBG">
        <div class="feature-slider-track">
            <div class="feature-slide"><a href="{{ url('/sekolah') }}" class="feature-card h-100"><div class="feature-icon"><i class="bi bi-buildings"></i></div><h6>Data Sekolah</h6><p>Mengelola identitas sekolah, seperti nama dan informasi wilayah, sebagai data dasar dalam sistem MBG.</p><span class="feature-open">Buka fitur <i class="bi bi-arrow-right"></i></span><span class="feature-arrow"><i class="bi bi-arrow-up-right"></i></span></a></div>
            <div class="feature-slide"><a href="{{ url('/penerima') }}" class="feature-card h-100"><div class="feature-icon"><i class="bi bi-people"></i></div><h6>Data Penerima MBG</h6><p>Mencatat dan memperbarui informasi peserta didik penerima manfaat serta keterkaitannya dengan sekolah.</p><span class="feature-open">Buka fitur <i class="bi bi-arrow-right"></i></span><span class="feature-arrow"><i class="bi bi-arrow-up-right"></i></span></a></div>
            <div class="feature-slide"><a href="{{ url('/menu-makanan') }}" class="feature-card h-100"><div class="feature-icon"><i class="bi bi-egg-fried"></i></div><h6>Menu Makanan</h6><p>Menyimpan daftar menu makanan dan informasi pendukung yang digunakan dalam perencanaan program.</p><span class="feature-open">Buka fitur <i class="bi bi-arrow-right"></i></span><span class="feature-arrow"><i class="bi bi-arrow-up-right"></i></span></a></div>
            <div class="feature-slide"><a href="{{ url('/jadwal-distribusi') }}" class="feature-card h-100"><div class="feature-icon"><i class="bi bi-calendar-week"></i></div><h6>Jadwal Distribusi</h6><p>Mencatat rencana waktu distribusi dan informasi terkait pelaksanaan penyaluran ke sekolah.</p><span class="feature-open">Buka fitur <i class="bi bi-arrow-right"></i></span><span class="feature-arrow"><i class="bi bi-arrow-up-right"></i></span></a></div>
            <div class="feature-slide"><a href="{{ url('/penyaluran') }}" class="feature-card h-100"><div class="feature-icon"><i class="bi bi-truck"></i></div><h6>Penyaluran MBG</h6><p>Mencatat jumlah porsi dan perkembangan penyaluran, serta memperbarui status kegiatan sesuai kondisi yang dilaporkan.</p><span class="feature-open">Buka fitur <i class="bi bi-arrow-right"></i></span><span class="feature-arrow"><i class="bi bi-arrow-up-right"></i></span></a></div>
            <div class="feature-slide"><a href="{{ url('/laporan') }}" class="feature-card h-100"><div class="feature-icon"><i class="bi bi-file-earmark-bar-graph"></i></div><h6>Laporan Penyaluran</h6><p>Meninjau rekap penyaluran berdasarkan tanggal dan status, melihat ringkasan, serta mencetak laporan.</p><span class="feature-open">Buka fitur <i class="bi bi-arrow-right"></i></span><span class="feature-arrow"><i class="bi bi-arrow-up-right"></i></span></a></div>
            <div class="feature-slide"><a href="{{ url('/system-management') }}" class="feature-card h-100"><div class="feature-icon"><i class="bi bi-sliders"></i></div><h6>System Management</h6><p>Mengakses pusat pengelolaan sistem, pengaturan modul, dan kendali administrasi aplikasi MBG.</p><span class="feature-open">Buka fitur <i class="bi bi-arrow-right"></i></span><span class="feature-arrow"><i class="bi bi-arrow-up-right"></i></span></a></div>
            <div class="feature-slide"><a href="{{ route('login') }}" class="feature-card h-100"><div class="feature-icon"><i class="bi bi-shield-lock"></i></div><h6>Login Petugas</h6><p>Masuk ke akun pengelola atau petugas untuk mengakses fitur administrasi dan autentikasi sistem.</p><span class="feature-open">Buka login <i class="bi bi-arrow-right"></i></span><span class="feature-arrow"><i class="bi bi-arrow-up-right"></i></span></a></div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="about-section" id="tentang">
    <div class="row align-items-center g-5">
        <div class="col-md-2"><div class="about-icon"><i class="bi bi-heart-pulse-fill"></i></div></div>
        <div class="col-md-10">
            <div class="section-label">Tentang Sistem</div>
            <h2 class="section-title">Gizi Baik, Masa Depan Lebih Baik.</h2>
            <p class="section-subtitle">Program Makan Bergizi Gratis merupakan upaya mendukung pemenuhan kebutuhan gizi masyarakat, khususnya anak-anak usia sekolah. Website MBG Information Management System dikembangkan sebagai sarana pencatatan dan pemantauan administrasi program.</p>
            <p class="section-subtitle">Melalui modul data sekolah, penerima manfaat, menu makanan, jadwal distribusi, penyaluran, dan laporan, pengelola dapat menyusun informasi secara lebih terstruktur. Dashboard menyajikan ringkasan dari data yang telah dimasukkan sehingga proses pemantauan dan evaluasi administrasi menjadi lebih mudah.</p>
            <p class="section-subtitle">Informasi pada sistem merupakan data yang dicatat oleh pengelola aplikasi. Karena itu, pembaruan dan pemeriksaan data secara berkala diperlukan agar informasi yang ditampilkan tetap sesuai dengan kondisi pencatatan.</p>
        </div>
    </div>
</section>

<!-- GALERI DOKUMENTASI MBG -->
<section class="container py-5" id="galeri">
    <div class="text-center mb-4">
        <div class="gold-line mx-auto mb-3"></div>
        <h2 class="fw-bold" style="color: var(--dark);">Galeri Program MBG</h2>
        <p class="text-muted">
            Dokumentasi kegiatan penyediaan dan penyaluran Makan Bergizi Gratis.
        </p>
    </div>

    <div class="row g-4">
        @forelse(($dokumentasis ?? collect()) as $item)
            @php
                $pathMedia = $item->gambar ?? '';
                $ekstensi = strtolower(pathinfo($pathMedia, PATHINFO_EXTENSION));
                $urlMedia = $pathMedia ? asset('storage/' . ltrim($pathMedia, '/')) : null;
            @endphp

            <div class="col-12 col-sm-6 col-lg-4">
                <article class="stat-card h-100 p-3">
                    @if($urlMedia && $ekstensi === 'mp4')
                        <video
                            controls
                            preload="metadata"
                            class="w-100 rounded-4"
                            style="height:230px; object-fit:cover; background:#000;"
                        >
                            <source src="{{ $urlMedia }}" type="video/mp4">
                            Browser Anda tidak mendukung pemutaran video.
                        </video>
                    @elseif($urlMedia)
                        <a href="{{ $urlMedia }}" target="_blank" rel="noopener noreferrer">
                            <img
                                src="{{ $urlMedia }}"
                                alt="{{ $item->judul }}"
                                class="w-100 rounded-4"
                                loading="lazy"
                                style="height:230px; object-fit:cover;"
                            >
                        </a>
                    @else
                        <div class="gallery-placeholder rounded-4">
                            <i class="bi bi-image"></i>
                            <span>File dokumentasi tidak tersedia.</span>
                        </div>
                    @endif

                    <div class="mt-3">
                        <h6 class="fw-bold mb-2">{{ $item->judul }}</h6>

                        @if($item->tanggal)
                            <div class="small text-muted mb-2">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                            </div>
                        @endif

                        @if($item->kategori)
                            <div class="small text-success fw-semibold mb-2">
                                <i class="bi bi-tag me-1"></i>
                                {{ $item->kategori }}
                            </div>
                        @endif

                        @if($item->keterangan)
                            <p class="small text-muted mb-0">{{ $item->keterangan }}</p>
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="gallery-placeholder rounded-4">
                    <i class="bi bi-images"></i>
                    <span>Belum ada dokumentasi kegiatan MBG.</span>
                </div>
            </div>
        @endforelse
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('dokumentasi.index') }}"
           class="btn btn-success rounded-pill px-4 py-2">
            Lihat Semua Dokumentasi
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="fw-bold text-white mb-2">MBG INFORMATION SYSTEM</div>
    <div class="footer-links">
        <a href="#beranda">Beranda</a>
        <a href="#statistik">Statistik</a>
        <a href="#informasi">Informasi Program</a>
        <a href="#fitur">Manajemen</a>
        <a href="{{ url('/system-management') }}">System Management</a>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ url('/laporan') }}">Laporan</a>
    </div>
    <div>
        &copy; {{ date('Y') }} Sistem Informasi Manajemen dan Monitoring
        Program Makan Bergizi Gratis.
    </div>
</footer>

<script>
    const video = document.getElementById('heroVideo');
    const soundButton = document.getElementById('soundButton');

    if (video) {
        video.muted = true;
        video.play().catch(function () {
            console.log('Autoplay dibatasi browser. Pengunjung dapat memutar video secara manual.');
        });
    }

    function toggleSound() {
        if (!video || !soundButton) return;
        video.muted = !video.muted;

        if (video.muted) {
            soundButton.innerHTML =
                '<i class="bi bi-volume-mute-fill me-1"></i> Aktifkan Suara';
        } else {
            soundButton.innerHTML =
                '<i class="bi bi-volume-up-fill me-1"></i> Matikan Suara';
        }
    }

    function toggleMenu() {
        document.getElementById('navMenu').classList.toggle('show');
    }

    document.querySelectorAll('.nav-menu a').forEach(function(link) {
        link.addEventListener('click', function() {
            document.getElementById('navMenu').classList.remove('show');
        });
    });
</script>

<!-- LIBRARY CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- GRAFIK STATISTIK MBG -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        document.querySelectorAll('#grafikProgram, #grafikPenyaluran').forEach(function(canvas) {
            const info = document.createElement('p');
            info.className = 'text-muted text-center mt-5';
            info.textContent = 'Grafik belum dapat dimuat. Periksa koneksi internet lalu muat ulang halaman.';
            canvas.parentElement.replaceChild(info, canvas);
        });
        return;
    }

    const grafikProgram = document.getElementById('grafikProgram');

    if (grafikProgram) {
        new Chart(grafikProgram, {
            type: 'bar',
            data: {
                labels: [
                    'Sekolah',
                    'Penerima',
                    'Menu Makanan',
                    'Jadwal'
                ],
                datasets: [{
                    label: 'Jumlah Data',
                    data: [
                        {{ $jumlahSekolah }},
                        {{ $jumlahPenerima }},
                        {{ $jumlahMenu }},
                        {{ $jumlahJadwal }}
                    ],
                    backgroundColor: [
                        '#087653',
                        '#2b6cb0',
                        '#d6ad55',
                        '#064e3b'
                    ],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    const grafikPenyaluran = document.getElementById('grafikPenyaluran');

    if (grafikPenyaluran) {
        const totalStatusPenyaluran = {{ $penyaluranSelesai + $penyaluranProses + $penyaluranTertunda }};
        if (totalStatusPenyaluran === 0) {
            const infoKosong = document.createElement('p');
            infoKosong.className = 'text-muted text-center mt-5';
            infoKosong.textContent = 'Belum ada data penyaluran untuk ditampilkan.';
            grafikPenyaluran.parentElement.replaceChild(infoKosong, grafikPenyaluran);
        } else {
            new Chart(grafikPenyaluran, {
                type: 'doughnut',
                data: {
                    labels: [
                        'Selesai',
                        'Dalam Proses',
                        'Tertunda'
                    ],
                    datasets: [{
                        data: [
                            {{ $penyaluranSelesai }},
                            {{ $penyaluranProses }},
                            {{ $penyaluranTertunda }}
                        ],
                        backgroundColor: [
                            '#087653',
                            '#d6ad55',
                            '#dc3545'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    }

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.getElementById('featureSlider');
    const prev = document.getElementById('featurePrev');
    const next = document.getElementById('featureNext');
    if (!slider || !prev || !next) return;
    const step = () => {
        const card = slider.querySelector('.feature-slide');
        return card ? card.getBoundingClientRect().width + 18 : slider.clientWidth * 0.8;
    };
    prev.addEventListener('click', () => slider.scrollBy({ left: -step(), behavior: 'smooth' }));
    next.addEventListener('click', () => slider.scrollBy({ left: step(), behavior: 'smooth' }));
});
</script>

</body>
</html>
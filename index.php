<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineTrack | Senin Sinema Günlüğün</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,700;1,300&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --red: #E8192C; 
            --red-dim: rgba(232, 25, 44, 0.15);
            --red-glow: rgba(232, 25, 44, 0.35);
            --bg: #07070A; 
            --surface: #0F0F14;
            --surface2: #161620;
            --border: rgba(255,255,255,0.06);
            --border-hover: rgba(232, 25, 44, 0.5);
            --text-muted: rgba(255,255,255,0.4);
            --text-mid: rgba(255,255,255,0.7);
            --gold: #F5C518;
            --font-display: 'Bebas Neue', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        
        html { scroll-behavior: smooth; }

        body { 
            background-color: var(--bg); 
            color: #fff; 
            font-family: var(--font-body);
            overflow-x: hidden;
            cursor: default;
        }

        /* ─── CUSTOM SCROLLBAR ─── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--red); border-radius: 10px; }

        /* ─── NOISE OVERLAY ─── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='1'/%3E%3C/svg%3E");
            opacity: 0.025;
            pointer-events: none;
            z-index: 9999;
        }

        /* ─── NAVBAR ─── */
        .navbar { 
            background: rgba(7, 7, 10, 0.85) !important; 
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--border);
            padding: 14px 0;
            transition: all 0.3s ease;
        }

        .navbar-brand { 
            font-family: var(--font-display);
            color: #fff !important; 
            font-size: 1.8rem;
            letter-spacing: 3px;
            line-height: 1;
            position: relative;
        }
        .navbar-brand span { color: var(--red); }
        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 100%; height: 1px;
            background: linear-gradient(90deg, var(--red), transparent);
        }

        .nav-link {
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-muted) !important;
            padding: 6px 14px !important;
            transition: color 0.2s;
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0; left: 50%;
            transform: translateX(-50%);
            width: 0; height: 1px;
            background: var(--red);
            transition: width 0.3s ease;
        }
        .nav-link:hover { color: #fff !important; }
        .nav-link:hover::after { width: 60%; }

        /* ─── SEARCH ─── */
        .search-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .search-wrap .search-icon {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            font-size: 0.8rem;
            pointer-events: none;
            transition: color 0.3s;
        }
        .search-input {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 9px 16px 9px 36px;
            color: #fff;
            font-family: var(--font-body);
            font-size: 0.85rem;
            outline: none;
            width: 200px;
            transition: all 0.35s ease;
        }
        .search-input::placeholder { color: var(--text-muted); }
        .search-input:focus { 
            width: 260px; 
            border-color: var(--red);
            background: #1a1a22;
            box-shadow: 0 0 0 3px var(--red-dim);
        }
        .search-wrap:focus-within .search-icon { color: var(--red); }

        /* ─── USER CHIP ─── */
        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 5px 14px 5px 6px;
            transition: border-color 0.3s;
            cursor: pointer;
        }
        .user-chip:hover { border-color: var(--red); }
        .user-avatar { 
            width: 32px; height: 32px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid var(--red);
        }
        .user-name { font-size: 0.82rem; font-weight: 500; color: var(--text-mid); white-space: nowrap; }
        .user-name strong { color: #fff; }

        /* ─── HERO ─── */
        .hero { 
            height: 72vh;
            min-height: 500px;
            background: 
                linear-gradient(105deg, rgba(7,7,10,1) 0%, rgba(7,7,10,0.88) 45%, rgba(7,7,10,0.3) 75%, transparent 100%),
                linear-gradient(to top, rgba(7,7,10,1) 0%, transparent 40%),
                url('images/bb.jpg') center/cover no-repeat; 
            display: flex; 
            align-items: center;
            position: relative;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--red-dim);
            border: 1px solid var(--border-hover);
            border-radius: 4px;
            padding: 5px 12px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--red);
            margin-bottom: 22px;
        }
        .hero-eyebrow::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--red);
            animation: pulse-dot 2s infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.7); }
        }

        .hero h1 { 
            font-family: var(--font-display);
            font-size: clamp(3rem, 6vw, 5.5rem); 
            line-height: 1;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }
        .hero h1 .accent { 
            color: var(--red);
            position: relative;
            display: inline-block;
        }

        .hero-desc {
            font-size: 0.95rem;
            color: var(--text-mid);
            line-height: 1.7;
            max-width: 420px;
            margin-bottom: 32px;
            font-weight: 300;
        }

        .btn-hero {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--red);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 14px 28px;
            font-family: var(--font-body);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.1);
            opacity: 0;
            transition: opacity 0.2s;
        }
        .btn-hero:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 28px var(--red-glow);
        }
        .btn-hero:hover::after { opacity: 1; }
        .btn-hero:active { transform: translateY(0); }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            color: var(--text-mid);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 14px 28px;
            font-family: var(--font-body);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .btn-ghost:hover { 
            border-color: rgba(255,255,255,0.3);
            color: #fff;
        }

        .hero-stats {
            display: flex;
            gap: 32px;
            margin-top: 40px;
        }
        .hero-stat { text-align: left; }
        .hero-stat-num {
            font-family: var(--font-display);
            font-size: 2rem;
            color: #fff;
            line-height: 1;
            letter-spacing: 1px;
        }
        .hero-stat-num span { color: var(--red); }
        .hero-stat-label {
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        /* ─── SECTION HEADER ─── */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }
        .section-title {
            font-family: var(--font-display);
            font-size: 1.6rem;
            letter-spacing: 2px;
            position: relative;
            padding-left: 16px;
        }
        .section-title::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 4px; height: 70%;
            background: var(--red);
            border-radius: 2px;
        }
        .see-all {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--red);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: gap 0.2s;
        }
        .see-all:hover { color: var(--red); gap: 10px; }

        /* ─── MOVIE CARDS ─── */
        .movie-card {
            background: var(--surface);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
            position: relative;
            height: 100%;
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .movie-card:hover { 
            transform: translateY(-8px) scale(1.01);
            border-color: var(--border-hover);
            box-shadow: 0 20px 50px rgba(0,0,0,0.6), 0 0 0 1px var(--red-dim);
        }

        .movie-img-wrap {
            position: relative;
            overflow: hidden;
        }
        .movie-img { 
            width: 100%; 
            height: 300px; 
            object-fit: cover; 
            display: block;
            transition: transform 0.5s ease;
        }
        .movie-card:hover .movie-img { transform: scale(1.05); }

        .movie-img-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(7,7,10,0.95) 0%, rgba(7,7,10,0.3) 40%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .movie-card:hover .movie-img-overlay { opacity: 1; }

        .action-overlay {
            position: absolute;
            top: 12px; right: 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            opacity: 0;
            transform: translateX(8px);
            transition: all 0.3s ease;
        }
        .movie-card:hover .action-overlay { 
            opacity: 1;
            transform: translateX(0);
        }

        .btn-circle {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: rgba(7, 7, 10, 0.8);
            border: 1px solid var(--border);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 0.8rem;
            backdrop-filter: blur(8px);
            transition: all 0.2s;
        }
        .btn-circle:hover { 
            background: var(--red); 
            border-color: var(--red);
            color: #fff;
            transform: scale(1.1);
        }

        .card-content { padding: 14px 16px 16px; }

        .rating-row {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
        }
        .stars { color: var(--gold); font-size: 0.75rem; display: flex; gap: 2px; }
        .rating-num { 
            font-family: var(--font-display);
            font-size: 1rem;
            color: #fff;
            letter-spacing: 1px;
        }

        .movie-title { 
            font-weight: 600;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 4px;
        }
        .movie-meta { 
            font-size: 0.78rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .movie-meta span::before {
            content: '·';
            margin-right: 6px;
        }
        .movie-meta span:first-child::before { content: none; }

        /* ─── GENRE TAG ─── */
        .genre-tag {
            display: inline-block;
            background: var(--red-dim);
            border: 1px solid rgba(232,25,44,0.2);
            color: var(--red);
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 3px;
            margin-top: 8px;
        }

        /* ─── REVIEWS ─── */
        .review-card {
            background: var(--surface);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 14px;
            border: 1px solid var(--border);
            border-left: 3px solid var(--red);
            transition: border-color 0.3s, transform 0.3s;
            position: relative;
            overflow: hidden;
        }
        .review-card::before {
            content: '"';
            position: absolute;
            top: -10px; right: 16px;
            font-family: Georgia, serif;
            font-size: 6rem;
            color: var(--red-dim);
            line-height: 1;
            pointer-events: none;
        }
        .review-card:hover {
            border-color: var(--border-hover);
            transform: translateX(4px);
        }

        .review-avatar { 
            width: 38px; height: 38px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid var(--border);
        }
        .reviewer-name { font-weight: 600; font-size: 0.9rem; }
        .reviewer-movie { font-size: 0.75rem; color: var(--text-muted); }
        .review-text { 
            font-size: 0.85rem; 
            color: var(--text-mid);
            font-style: italic;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        .badge-score { 
            background: var(--red-dim); 
            color: var(--red); 
            border: 1px solid rgba(232,25,44,0.3);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 4px;
            font-family: var(--font-display);
            letter-spacing: 1px;
        }
        .like-count {
            font-size: 0.78rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .like-count:hover { color: #ff6b81; }
        .like-count i { font-size: 0.75rem; }

        /* ─── SUGGESTION FORM ─── */
        .suggestion-card {
            background: var(--surface);
            border-radius: 16px;
            padding: 36px;
            border: 1px solid var(--border);
            margin-top: 40px;
            position: relative;
            overflow: hidden;
        }
        .suggestion-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 2px;
            background: linear-gradient(90deg, var(--red), transparent);
        }

        .form-section-title {
            font-family: var(--font-display);
            font-size: 1.5rem;
            letter-spacing: 2px;
            margin-bottom: 4px;
        }
        .form-section-sub {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 24px;
        }
        .form-label { 
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
            display: block;
        }
        .custom-input {
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            color: #fff;
            border-radius: 8px;
            padding: 12px 16px;
            width: 100%;
            font-family: var(--font-body);
            font-size: 0.9rem;
            transition: all 0.3s;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
        }
        .custom-input::placeholder { color: var(--text-muted); }
        .custom-input:focus { 
            background: rgba(255,255,255,0.07);
            border-color: var(--red);
            box-shadow: 0 0 0 3px var(--red-dim);
        }
        select.custom-input { 
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='rgba(255,255,255,0.3)' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
        }
        select.custom-input option { background: var(--surface); }

        .btn-submit {
            width: 100%;
            background: var(--red);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 15px;
            font-family: var(--font-body);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.25s;
            margin-top: 8px;
            position: relative;
            overflow: hidden;
        }
        .btn-submit::before {
            content: '';
            position: absolute;
            top: 50%; left: 50%;
            width: 0; height: 0;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.5s, height 0.5s;
        }
        .btn-submit:hover { 
            transform: translateY(-2px);
            box-shadow: 0 10px 30px var(--red-glow);
        }
        .btn-submit:hover::before { width: 400px; height: 400px; }

        /* ─── SIDEBAR TITLE ─── */
        .sidebar-title {
            font-family: var(--font-display);
            font-size: 1.4rem;
            letter-spacing: 2px;
            padding-left: 14px;
            border-left: 3px solid var(--red);
            margin-bottom: 20px;
        }

        /* ─── FOOTER ─── */
        footer {
            border-top: 1px solid var(--border);
            padding: 40px 0;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.82rem;
            letter-spacing: 0.5px;
        }
        footer .footer-brand {
            font-family: var(--font-display);
            font-size: 1.2rem;
            letter-spacing: 3px;
            color: var(--text-mid);
            margin-bottom: 8px;
            display: block;
        }
        footer .footer-brand span { color: var(--red); }

        /* ─── DIVIDER ─── */
        .red-divider {
            height: 1px;
            background: linear-gradient(90deg, var(--red), transparent);
            opacity: 0.3;
            margin: 48px 0;
        }

        /* ─── FADE IN ANIMATIONS ─── */
        .fade-up {
            opacity: 0;
            transform: translateY(24px);
            animation: fadeUp 0.6s ease forwards;
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.45s; }
        .delay-5 { animation-delay: 0.6s; }

        /* ─── SCROLL INDICATOR ─── */
        .scroll-progress {
            position: fixed;
            top: 0; left: 0;
            height: 2px;
            background: var(--red);
            z-index: 9998;
            transform-origin: left;
            transform: scaleX(0);
            transition: transform 0.1s linear;
        }

        /* ─── MOBILE ─── */
        @media (max-width: 991.98px) {
            .hero { height: 55vh; text-align: center; }
            .hero-desc { margin: 0 auto 28px; }
            .hero-stats { justify-content: center; }
            .d-lg-flex { display: flex !important; }
            .search-input { width: 100% !important; }
        }
    </style>
</head>
<body>

    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- ─── NAVBAR ─── -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">CINE<span>TRACK</span></a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto ms-4">
                    <li class="nav-item"><a class="nav-link" href="#">Keşfet</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Topluluk</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Listelerim</a></li>
                </ul>
                
                <div class="d-flex align-items-center gap-3 flex-wrap flex-lg-nowrap mt-3 mt-lg-0">
                    <div class="search-wrap">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Film veya yönetmen ara...">
                    </div>
                    <div class="user-chip d-none d-md-flex">
                        <img src="https://i.pinimg.com/736x/99/80/89/9980890f91c80686f189459a8c5868b6.jpg" class="user-avatar" alt="Profil">
                        <span class="user-name">Merhaba, <strong>Sibel İnci</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- ─── HERO ─── -->
    <header class="hero">
        <div class="container">
            <div class="col-lg-6">
                <div class="hero-eyebrow fade-up">Topluluk Aktif</div>
                <h1 class="fade-up delay-1">İzlediğin Her<br>Filmi <span class="accent">Not Et.</span></h1>
                <p class="hero-desc fade-up delay-2">Kendi film kütüphaneni oluştur, arkadaşlarının ne izlediğini gör ve favori sahnelerini yorumla.</p>
                <div class="d-flex gap-3 flex-wrap fade-up delay-3">
                    <button class="btn-hero"><i class="fas fa-plus"></i>Listeye Ekle</button>
                    <button class="btn-ghost"><i class="fas fa-play"></i>Keşfet</button>
                </div>
                <div class="hero-stats fade-up delay-4">
                    <div class="hero-stat">
                        <div class="hero-stat-num">12<span>K</span></div>
                        <div class="hero-stat-label">Film</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">48<span>K</span></div>
                        <div class="hero-stat-label">Üye</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-num">220<span>K</span></div>
                        <div class="hero-stat-label">Yorum</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ─── MAIN ─── -->
    <main class="container my-5">
        <div class="row g-5">
            
            <!-- LEFT COL -->
            <div class="col-lg-8">

                <div class="section-header">
                    <h2 class="section-title">Popüler Filmler</h2>
                    <a href="#" class="see-all">Tümünü Gör <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="row g-4">
                    <!-- Card 1 -->
                    <div class="col-md-4 col-6">
                        <div class="movie-card">
                            <div class="action-overlay">
                                <a href="#" class="btn-circle" title="Kaydet"><i class="fas fa-bookmark"></i></a>
                                <a href="#" class="btn-circle" title="Beğen"><i class="fas fa-heart"></i></a>
                                <a href="#" class="btn-circle" title="Detay"><i class="fas fa-info"></i></a>
                            </div>
                            <div class="movie-img-wrap">
                                <img src="https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_.jpg" class="movie-img" alt="Inception">
                                <div class="movie-img-overlay"></div>
                            </div>
                            <div class="card-content">
                                <div class="rating-row">
                                    <div class="stars">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                                    </div>
                                    <span class="rating-num">8.8</span>
                                </div>
                                <div class="movie-title">Inception</div>
                                <div class="movie-meta">
                                    <span>2010</span>
                                    <span>Nolan</span>
                                </div>
                                <span class="genre-tag">Sci-Fi</span>
                            </div>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div class="col-md-4 col-6">
                        <div class="movie-card">
                            <div class="action-overlay">
                                <a href="#" class="btn-circle" title="Kaydet"><i class="fas fa-bookmark"></i></a>
                                <a href="#" class="btn-circle" title="Beğen"><i class="fas fa-heart"></i></a>
                                <a href="#" class="btn-circle" title="Detay"><i class="fas fa-info"></i></a>
                            </div>
                            <div class="movie-img-wrap">
                                <img src="https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_.jpg" class="movie-img" alt="The Dark Knight">
                                <div class="movie-img-overlay"></div>
                            </div>
                            <div class="card-content">
                                <div class="rating-row">
                                    <div class="stars">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </div>
                                    <span class="rating-num">9.0</span>
                                </div>
                                <div class="movie-title">The Dark Knight</div>
                                <div class="movie-meta">
                                    <span>2008</span>
                                    <span>Action</span>
                                </div>
                                <span class="genre-tag">Action</span>
                            </div>
                        </div>
                    </div>
                    <!-- Card 3 -->
                    <div class="col-md-4 col-6">
                        <div class="movie-card">
                            <div class="action-overlay">
                                <a href="#" class="btn-circle" title="Kaydet"><i class="fas fa-bookmark"></i></a>
                                <a href="#" class="btn-circle" title="Beğen"><i class="fas fa-heart"></i></a>
                                <a href="#" class="btn-circle" title="Detay"><i class="fas fa-info"></i></a>
                            </div>
                            <div class="movie-img-wrap">
                                <img src="https://m.media-amazon.com/images/M/MV5BM2MyNjYxNmUtYTAwNi00MTYxLWJmNWYtYzZlODY3ZTk3OTFlXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_.jpg" class="movie-img" alt="The Godfather">
                                <div class="movie-img-overlay"></div>
                            </div>
                            <div class="card-content">
                                <div class="rating-row">
                                    <div class="stars">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                    </div>
                                    <span class="rating-num">9.2</span>
                                </div>
                                <div class="movie-title">The Godfather</div>
                                <div class="movie-meta">
                                    <span>1972</span>
                                    <span>Crime</span>
                                </div>
                                <span class="genre-tag">Crime</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="red-divider"></div>

                <!-- SUGGESTION FORM -->
                <div class="suggestion-card">
                    <h3 class="form-section-title">Önerin Var mı?</h3>
                    <p class="form-section-sub">Listemizde eksik olan içerikleri bize bildir, birlikte büyütelim.</p>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">İçerik Adı</label>
                            <input type="text" class="custom-input" placeholder="Örn: Breaking Bad">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tür</label>
                            <select class="custom-input">
                                <option>Film</option>
                                <option>Dizi</option>
                                <option>Belgesel</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <input type="text" class="custom-input" placeholder="Drama, Bilim Kurgu...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Yayın Yılı</label>
                            <input type="text" class="custom-input" placeholder="2024">
                        </div>
                        <div class="col-12">
                            <button class="btn-submit">Öneriyi Gönder <i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COL -->
            <div class="col-lg-4">
                <h2 class="sidebar-title">Son Yorumlar</h2>
                
                <div class="review-card">
                    <div class="d-flex align-items-center gap-3 mb-14" style="margin-bottom:14px">
                        <img src="https://ui-avatars.com/api/?name=Ahmet+Yilmaz&background=E8192C&color=fff&bold=true" class="review-avatar" alt="Ahmet">
                        <div>
                            <div class="reviewer-name">Ahmet Yılmaz</div>
                            <div class="reviewer-movie"><i class="fas fa-film me-1"></i>Inception için</div>
                        </div>
                    </div>
                    <p class="review-text">"Rüya içinde rüya... Nolan gerçekten bir dahi."</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="badge-score">10 / 10</span>
                        <span class="like-count"><i class="far fa-heart"></i> 24</span>
                    </div>
                </div>

                <div class="review-card">
                    <div class="d-flex align-items-center gap-3" style="margin-bottom:14px">
                        <img src="https://ui-avatars.com/api/?name=Selin+Su&background=1a1a22&color=E8192C&bold=true" class="review-avatar" alt="Selin">
                        <div>
                            <div class="reviewer-name">Selin Su</div>
                            <div class="reviewer-movie"><i class="fas fa-film me-1"></i>The Matrix için</div>
                        </div>
                    </div>
                    <p class="review-text">"Kırmızı hapı seçtiğime pişman değilim!"</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="badge-score">9 / 10</span>
                        <span class="like-count"><i class="far fa-heart"></i> 12</span>
                    </div>
                </div>

                <div class="review-card">
                    <div class="d-flex align-items-center gap-3" style="margin-bottom:14px">
                        <img src="https://ui-avatars.com/api/?name=Kemal+Oz&background=1a1a22&color=E8192C&bold=true" class="review-avatar" alt="Kemal">
                        <div>
                            <div class="reviewer-name">Kemal Öz</div>
                            <div class="reviewer-movie"><i class="fas fa-film me-1"></i>The Godfather için</div>
                        </div>
                    </div>
                    <p class="review-text">"Teklifi reddedilemeyen bir sinema şaheseri."</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="badge-score">10 / 10</span>
                        <span class="like-count"><i class="far fa-heart"></i> 31</span>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <footer>
        <div class="container">
            <span class="footer-brand">CINE<span>TRACK</span></span>
            <p>© 2026 CineTrack · Muğla Meslek Yüksekokulu</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Scroll progress bar
        const progress = document.getElementById('scrollProgress');
        window.addEventListener('scroll', () => {
            const scrollTop = document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.transform = `scaleX(${scrollTop / docHeight})`;
        });

        // Like button toggle
        document.querySelectorAll('.like-count').forEach(btn => {
            btn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                const num = parseInt(this.textContent.trim());
                if (icon.classList.contains('far')) {
                    icon.classList.replace('far', 'fas');
                    this.style.color = '#ff6b81';
                    this.innerHTML = `<i class="fas fa-heart"></i> ${num + 1}`;
                } else {
                    icon.classList.replace('fas', 'far');
                    this.style.color = '';
                    this.innerHTML = `<i class="far fa-heart"></i> ${num - 1}`;
                }
            });
        });

        // Bookmark / heart toggle on cards
        document.querySelectorAll('.btn-circle').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                this.classList.toggle('active');
                if(this.classList.contains('active')) {
                    this.style.background = 'var(--red)';
                    this.style.borderColor = 'var(--red)';
                    this.style.color = '#fff';
                } else {
                    this.style.background = '';
                    this.style.borderColor = '';
                    this.style.color = '';
                }
            });
        });

        // Intersection Observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.movie-card, .review-card, .suggestion-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease, border-color 0.3s, box-shadow 0.3s';
            observer.observe(el);
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Portfolio | Website </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ========== PROJECT PAGE STYLES ========== */
        :root {
            --yellow: #ffcc0d;
            --black: #000;
            --white: #fff;
            --light-bg: #f5f5f5;
            --dark-bg: #111;
            --gray: #888;
            --border-bold: .5rem solid var(--black);
            --border-light: .2rem solid var(--black);
        }

        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            font-size: 62.5%;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--white);
            color: var(--black);
            overflow-x: hidden;
        }

        /* Back Navigation */
        .back-nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background-color: var(--white);
            border-bottom: var(--border-light);
            padding: 1.5rem 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .back-nav .back-link {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--black);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: .05rem;
            transition: color .3s ease;
        }

        .back-nav .back-link:hover {
            color: var(--yellow);
        }

        .back-nav .back-link i {
            font-size: 1.8rem;
            transition: transform .3s ease;
        }

        .back-nav .back-link:hover i {
            transform: translateX(-.5rem);
        }

        .back-nav .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .1rem;
        }

        .back-nav .nav-brand span {
            color: var(--yellow);
            background-color: var(--black);
            padding: .2rem .8rem;
            margin-right: .5rem;
        }

        /* Hero Section */
        .project-hero {
            margin-top: 6rem;
            padding: 5rem 3rem 0;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .project-hero .project-badge {
            display: inline-block;
            padding: .8rem 2rem;
            background-color: var(--yellow);
            font-size: 1.4rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1rem;
            margin-bottom: 2rem;
        }

        .project-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 7rem;
            font-weight: 900;
            line-height: 1;
            text-transform: uppercase;
            margin-bottom: 2rem;
        }

        .project-hero .project-subtitle {
            font-size: 2rem;
            color: var(--gray);
            line-height: 1.6;
            max-width: 800px;
            margin-bottom: 2rem;
        }

        .project-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .project-meta .meta-item {
            display: flex;
            align-items: center;
            gap: .8rem;
            font-size: 1.5rem;
            font-weight: 500;
        }

        .project-meta .meta-item i {
            color: var(--white);
            font-size: 1.6rem;
            background-color: var(--black);
            width: 4rem;
            height: 4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        /* ========== STICKY ACTION TOOLBAR ========== */
        .project-toolbar {
            position: sticky;
            top: 5.5rem;
            z-index: 999;
            background-color: var(--white);
            border-bottom: var(--border-light);
            border-top: var(--border-light);
            padding: 1.5rem 3rem;
            max-width: 1400px;
            margin: 3rem auto 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1.5rem;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            padding: 1.2rem 2.5rem;
            font-size: 1.4rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05rem;
            text-decoration: none;
            border: var(--border-light);
            cursor: pointer;
            transition: all .3s ease;
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            transition: left .3s ease;
            z-index: -1;
        }

        .action-btn:hover::before {
            left: 0;
        }

        .action-btn i {
            font-size: 1.6rem;
        }

        .action-btn.btn-github {
            background-color: var(--black);
            color: var(--white);
            border-color: var(--black);
        }

        .action-btn.btn-github::before { background-color: #333; }
        .action-btn.btn-github:hover { color: var(--white); }

        .action-btn.btn-live {
            background-color: var(--yellow);
            color: var(--black);
            border-color: var(--black);
        }

        .action-btn.btn-live::before { background-color: #ffe066; }

        .action-btn.btn-video {
            background-color: var(--white);
            color: var(--black);
        }

        .action-btn.btn-video::before { background-color: var(--light-bg); }

        .action-btn.btn-download {
            background-color: var(--white);
            color: var(--black);
        }

        .action-btn.btn-download::before { background-color: var(--light-bg); }

        .action-btn .status {
            font-size: .9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1rem;
            padding: .2rem .6rem;
            border-radius: .3rem;
            margin-left: .5rem;
        }

        .status-live { background-color: #27ae60; color: var(--white); }
        .status-soon { background-color: #e67e22; color: var(--white); }

        /* ========== EXPANDED SCREENSHOTS GALLERY ========== */
        .screenshots {
            max-width: 1400px;
            margin: 4rem auto;
            padding: 0 3rem;
        }

        .screenshots h2 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            text-transform: uppercase;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: var(--border-bold);
            display: inline-block;
        }

        .screenshots .section-hint {
            font-size: 1.4rem;
            color: var(--gray);
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: .8rem;
        }

        .screenshots .section-hint i { color: var(--yellow); font-size: 1.6rem; }

        .screenshots-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }

        /* Full width featured image */
        .screenshot-card.full-width {
            grid-column: 1 / -1;
        }

        .screenshot-card {
            border: var(--border-light);
            overflow: hidden;
            transition: all .3s ease;
            position: relative;
        }

        .screenshot-card:hover {
            transform: translateY(-.5rem);
            box-shadow: 0 1rem 4rem rgba(0,0,0,0.15);
        }

        .screenshot-card .screenshot-img {
            width: 100%;
            height: 45rem;
            object-fit: cover;
            display: block;
            cursor: zoom-in;
            transition: transform .5s ease;
        }

        .screenshot-card.full-width .screenshot-img {
            height: 60rem; /* Even taller for the main showcase */
        }

        .screenshot-card:hover .screenshot-img {
            transform: scale(1.03);
        }

        .screenshot-card .zoom-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            width: 7rem;
            height: 7rem;
            background-color: rgba(0,0,0,0.8);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            border-radius: 50%;
            opacity: 0;
            transition: all .3s ease;
            pointer-events: none;
            z-index: 2;
        }

        .screenshot-card:hover .zoom-icon {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        .screenshot-card .screenshot-placeholder {
            width: 100%;
            height: 45rem;
            background-color: var(--light-bg);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            color: #ccc;
        }

        .screenshot-card.full-width .screenshot-placeholder {
            height: 60rem;
        }

        .screenshot-card .screenshot-placeholder i { font-size: 5rem; }
        .screenshot-card .screenshot-placeholder span {
            font-size: 1.6rem;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: .1rem;
        }

        .screenshot-card .screenshot-label {
            padding: 1.8rem;
            font-size: 1.6rem;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
            background-color: var(--white);
            border-top: .1rem solid #eee;
        }

        /* ========== VIDEO SECTION ========== */
        .video-section {
            max-width: 1400px;
            margin: 0 auto 5rem;
            padding: 0 3rem;
        }

        .video-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            text-transform: uppercase;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: var(--border-bold);
            display: inline-block;
        }

        .video-section .section-hint {
            font-size: 1.4rem;
            color: var(--gray);
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: .8rem;
        }

        .video-section .section-hint i { color: var(--yellow); font-size: 1.6rem; }

        .video-wrapper {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            border: var(--border-bold);
            background-color: var(--light-bg);
            overflow: hidden;
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            border: none;
        }

        .video-placeholder {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            background-color: var(--light-bg);
            cursor: pointer;
            transition: background-color .3s ease;
        }

        .video-placeholder:hover { background-color: #e8e8e8; }

        .video-placeholder .play-circle {
            width: 12rem;
            height: 12rem;
            border: var(--border-bold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--yellow);
            transition: all .3s ease;
        }

        .video-placeholder:hover .play-circle {
            background-color: var(--black);
            border-color: var(--yellow);
            transform: scale(1.1);
        }

        .video-placeholder:hover .play-circle i {
            color: var(--yellow);
            margin-left: .8rem;
        }

        .video-placeholder .play-circle i {
            font-size: 4rem;
            color: var(--black);
            transition: all .3s ease;
        }

        .video-placeholder span {
            font-size: 1.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1rem;
            color: var(--gray);
        }

        /* ========== DETAILS / TEXT SECTIONS ========== */
        .project-details {
            max-width: 1400px;
            margin: 5rem auto;
            padding: 0 3rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
        }

        .detail-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            text-transform: uppercase;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: var(--border-bold);
            display: inline-block;
        }

        .detail-section p {
            font-size: 1.6rem;
            line-height: 1.8;
            color: #444;
            margin-bottom: 1.5rem;
        }

        .detail-section ul {
            list-style: none;
            padding: 0;
        }

        .detail-section ul li {
            font-size: 1.6rem;
            line-height: 1.8;
            color: #444;
            padding: .8rem 0 .8rem 3rem;
            position: relative;
            border-bottom: .1rem solid #eee;
        }

        .detail-section ul li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 1rem;
            height: 1rem;
            background-color: var(--yellow);
        }

        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .tech-tag {
            padding: 1rem 2rem;
            border: var(--border-light);
            font-size: 1.4rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05rem;
            transition: all .3s ease;
        }

        .tech-tag:hover {
            background-color: var(--black);
            color: var(--white);
            border-color: var(--black);
        }

        .info-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .info-card {
            padding: 2.5rem;
            border: var(--border-light);
            text-align: center;
            transition: all .3s ease;
        }

        .info-card:hover {
            background-color: var(--black);
            color: var(--white);
            border-color: var(--black);
        }

        .info-card i {
            font-size: 3rem;
            color: var(--yellow);
            margin-bottom: 1rem;
            display: block;
        }

        .info-card h4 {
            font-size: 1.6rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: .5rem;
        }

        .info-card p {
            font-size: 1.3rem;
            color: var(--gray);
            margin: 0;
            line-height: 1.5;
        }

        .info-card:hover p { color: #ccc; }

        /* Challenges & Solutions */
        .challenges-section {
            max-width: 1400px;
            margin: 5rem auto;
            padding: 0 3rem;
        }

        .challenges-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            text-transform: uppercase;
            margin-bottom: 3rem;
            padding-bottom: 1rem;
            border-bottom: var(--border-bold);
            display: inline-block;
        }

        .challenge-item {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            padding: 3rem 0;
            border-bottom: .2rem solid #eee;
        }

        .challenge-item:last-child { border-bottom: none; }

        .challenge-item .challenge-label {
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .15rem;
            color: var(--gray);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .8rem;
        }

        .challenge-item .challenge-label i { font-size: 1.4rem; }
        .challenge-item .challenge-label.problem i { color: #e74c3c; }
        .challenge-item .challenge-label.solution i { color: #27ae60; }

        .challenge-item p {
            font-size: 1.5rem;
            line-height: 1.7;
            color: #444;
        }

        /* CTA Section */
        .project-cta {
            max-width: 1400px;
            margin: 5rem auto;
            padding: 0 3rem;
        }

        .cta-box {
            background-color: var(--black);
            color: var(--white);
            padding: 6rem;
            text-align: center;
            border: var(--border-bold);
        }

        .cta-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .cta-box h2 span { color: var(--yellow); }

        .cta-box p {
            font-size: 1.8rem;
            color: #ccc;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .cta-actions {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem 3.5rem;
            background-color: var(--yellow);
            color: var(--black);
            font-size: 1.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05rem;
            text-decoration: none;
            border: var(--border-bold);
            cursor: pointer;
            transition: all .3s ease;
        }

        .btn-primary:hover {
            background-color: var(--black);
            color: var(--yellow);
            border-color: var(--yellow);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem 3.5rem;
            background-color: transparent;
            color: var(--white);
            font-size: 1.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05rem;
            text-decoration: none;
            border: .2rem solid var(--white);
            cursor: pointer;
            transition: all .3s ease;
        }

        .btn-outline:hover {
            background-color: var(--white);
            color: var(--black);
        }

        /* Footer */
        .project-footer {
            margin-top: 5rem;
            border-top: var(--border-bold);
            padding: 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .project-footer p { font-size: 1.4rem; color: var(--gray); }
        .project-footer p span { font-weight: 700; color: var(--black); }

        .footer-socials { display: flex; gap: 1rem; }

        .footer-socials a {
            width: 4rem;
            height: 4rem;
            border: var(--border-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--black);
            text-decoration: none;
            transition: all .3s ease;
        }

        .footer-socials a:hover {
            background-color: var(--black);
            color: var(--white);
            border-color: var(--black);
        }

        /* ========== LIGHTBOX MODALS ========== */
        .lightbox, .video-lightbox {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            opacity: 0;
            transition: opacity .3s ease;
        }

        .lightbox.active, .video-lightbox.active {
            display: flex;
            opacity: 1;
        }

        .video-lightbox { z-index: 10000; }

        .lightbox img {
            max-width: 90vw;
            max-height: 85vh;
            object-fit: contain;
            border: .3rem solid var(--yellow);
        }

        .lightbox-close, .video-lightbox-close {
            position: absolute;
            top: 2rem; right: 2rem;
            width: 5rem; height: 5rem;
            background-color: var(--yellow);
            color: var(--black);
            border: none;
            font-size: 2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .3s ease;
            z-index: 10001;
        }

        .lightbox-close:hover, .video-lightbox-close:hover {
            background-color: var(--white);
            transform: rotate(90deg);
        }

        .lightbox-caption {
            margin-top: 1.5rem;
            font-size: 1.6rem;
            color: var(--white);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1rem;
        }

        .lightbox-counter {
            position: absolute;
            bottom: 2rem; left: 50%;
            transform: translateX(-50%);
            font-size: 1.4rem;
            color: #999;
        }

        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 5rem; height: 5rem;
            background-color: var(--yellow);
            color: var(--black);
            border: none;
            font-size: 2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .3s ease;
        }

        .lightbox-nav:hover { background-color: var(--white); }
        .lightbox-prev { left: 2rem; }
        .lightbox-next { right: 2rem; }

        .video-lightbox-wrapper {
            width: 90vw;
            max-width: 120rem;
            aspect-ratio: 16 / 9;
            border: .3rem solid var(--yellow);
            background-color: #000;
        }

        .video-lightbox-wrapper iframe, .video-lightbox-wrapper video {
            width: 100%; height: 100%; border: none;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 991px) {
            html { font-size: 55%; }
            .project-hero h1 { font-size: 5rem; }
            .project-details { grid-template-columns: 1fr; gap: 3rem; }
            .challenge-item { grid-template-columns: 1fr; gap: 1.5rem; }
            .info-cards { grid-template-columns: 1fr; }
            .screenshots-grid { grid-template-columns: 1fr; }
            .screenshot-card .screenshot-img { height: 30rem; }
            .screenshot-card.full-width .screenshot-img { height: 30rem; }
            .screenshot-card .screenshot-placeholder { height: 30rem; }
            .screenshot-card.full-width .screenshot-placeholder { height: 30rem; }
            .project-toolbar { position: relative; top: 0; }
            .cta-box { padding: 4rem 2rem; }
        }

        @media (max-width: 450px) {
            html { font-size: 50%; }
            .back-nav { padding: 1rem 1.5rem; }
            .project-hero { padding: 3rem 1.5rem 0; }
            .project-hero h1 { font-size: 4rem; }
            .project-toolbar { padding: 1.5rem; }
            .action-btn { padding: 1rem 1.5rem; font-size: 1.2rem; flex: 1 1 45%; justify-content: center; }
            .action-btn .status { display: none; }
            .screenshots, .video-section, .project-details, .challenges-section, .project-cta { padding: 0 1.5rem; }
            .project-footer { padding: 2rem 1.5rem; flex-direction: column; gap: 1.5rem; text-align: center; }
            .screenshot-card .screenshot-img, .screenshot-card .screenshot-placeholder { height: 22rem; }
            .lightbox-nav { width: 4rem; height: 4rem; font-size: 1.5rem; }
            .lightbox-prev { left: .5rem; }
            .lightbox-next { right: .5rem; }
        }
    </style>
</head>
<body>

    <!-- ========== BACK NAVIGATION ========== -->
    <nav class="back-nav">
        <a href="/" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Back to Portfolio
        </a>
        <div class="nav-brand">
            <span>JP</span> Portfolio
        </div>
    </nav>

    <!-- ========== MODALS ========== -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" id="lightbox-close" aria-label="Close"><i class="fas fa-times"></i></button>
        <button class="lightbox-nav lightbox-prev" id="lightbox-prev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
        <img src="" alt="Screenshot" id="lightbox-img">
        <button class="lightbox-nav lightbox-next" id="lightbox-next" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
        <div class="lightbox-caption" id="lightbox-caption"></div>
        <div class="lightbox-counter" id="lightbox-counter"></div>
    </div>

    <div class="video-lightbox" id="video-lightbox">
        <button class="video-lightbox-close" id="video-lightbox-close" aria-label="Close video"><i class="fas fa-times"></i></button>
        <div class="video-lightbox-wrapper" id="video-lightbox-wrapper"></div>
    </div>

    <!-- ========== 1. PROJECT HERO ========== -->
    <section class="project-hero">
        <span class="project-badge">Project 04 — Web Development</span>
        <h1>Personal<br>Portfolio<br>Website</h1>
        <p class="project-subtitle">
            A hand-coded, responsive portfolio website designed and developed from scratch to showcase 
            my skills, projects, education, and professional experience as an IT graduate and 
            junior software developer.
        </p>
        <div class="project-meta">
            <div class="meta-item"><i class="fas fa-calendar-alt"></i><span>2025</span></div>
            <div class="meta-item"><i class="fas fa-user"></i><span>Solo Project</span></div>
            <div class="meta-item"><i class="fas fa-layer-group"></i><span>Personal Use</span></div>
            <div class="meta-item"><i class="fas fa-code-branch"></i><span>Version 1.0</span></div>
        </div>
    </section>

    <!-- ========== 2. STICKY ACTION TOOLBAR ========== -->
    <div class="project-toolbar">
        <a href="https://github.com/Justinsimplyis" target="_blank" rel="noopener" class="action-btn btn-github">
            <i class="fab fa-github"></i> View Repository <span class="status status-live">Public</span>
        </a>
        <a href="https://justinsimplyis.github.io" target="_blank" rel="noopener" class="action-btn btn-live">
            <i class="fas fa-external-link-alt"></i> Live Demo <span class="status status-live">Live</span>
        </a>
        <button class="action-btn btn-video" id="open-video-btn">
            <i class="fas fa-play-circle"></i> Video Walkthrough <span class="status status-soon">Soon</span>
        </button>
        <a href="https://github.com/Justinsimplyis/Project_2_io/archive/refs/heads/main.zip" class="action-btn btn-download">
            <i class="fas fa-file-download"></i> Download Source
        </a>
    </div>

    <!-- ========== 3. EXPANDED SCREENSHOTS GALLERY ========== -->
    <section class="screenshots" id="screenshots">
        <h2>Screenshots & Showcase</h2>
        <p class="section-hint">
            <i class="fas fa-mouse-pointer"></i>
            Click any image to view fullscreen — use arrows to navigate
        </p>
        <div class="screenshots-grid">

            <!-- FEATURED FULL-WIDTH IMAGE -->
            <div class="screenshot-card full-width">
                <div class="screenshot-placeholder">
                    <i class="fas fa-desktop"></i>
                    <span>Full Homepage Showcase</span>
                </div>
                <div class="screenshot-label">Full Homepage View — Sidebar & Hero Section</div>
            </div>

            <!-- GRID IMAGES -->
            <div class="screenshot-card">
                <div class="screenshot-placeholder">
                    <i class="fas fa-user"></i>
                    <span>About Section</span>
                </div>
                <div class="screenshot-label">Biography & Contact Grid</div>
            </div>

            <div class="screenshot-card">
                <div class="screenshot-placeholder">
                    <i class="fas fa-cogs"></i>
                    <span>Skills Section</span>
                </div>
                <div class="screenshot-label">Progress Bars & Tool Tags</div>
            </div>

            <div class="screenshot-card">
                <div class="screenshot-placeholder">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Education Timeline</span>
                </div>
                <div class="screenshot-label">Education & Modules</div>
            </div>

            <div class="screenshot-card">
                <div class="screenshot-placeholder">
                    <i class="fas fa-briefcase"></i>
                    <span>Experience Timeline</span>
                </div>
                <div class="screenshot-label">Work Integrated Learning</div>
            </div>

            <div class="screenshot-card full-width">
                <div class="screenshot-placeholder">
                    <i class="fas fa-folder-open"></i>
                    <span>Projects & Services</span>
                </div>
                <div class="screenshot-label">Portfolio Cards & Service Offerings Grid</div>
            </div>

            <div class="screenshot-card">
                <div class="screenshot-placeholder">
                    <i class="fas fa-envelope"></i>
                    <span>Contact Section</span>
                </div>
                <div class="screenshot-label">Form & Details Split</div>
            </div>

            <div class="screenshot-card">
                <div class="screenshot-placeholder">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Mobile Responsive</span>
                </div>
                <div class="screenshot-label">Mobile Drawer Navigation</div>
            </div>

        </div>
    </section>

    <!-- ========== 4. VIDEO SECTION ========== -->
    <section class="video-section" id="video-section">
        <h2>Video Walkthrough</h2>
        <p class="section-hint">
            <i class="fas fa-video"></i>
            Full screen recording of the website — coming soon
        </p>
        <div class="video-wrapper">
            <div class="video-placeholder" id="video-placeholder">
                <div class="play-circle"><i class="fas fa-play"></i></div>
                <span>Video Walkthrough — Coming Soon</span>
            </div>
        </div>
    </section>

    <!-- ========== 5. PROJECT DETAILS (TEXT) ========== -->
    <section class="project-details">
        <div class="detail-section">
            <h2>About</h2>
            <p>
                This portfolio website was built as a capstone personal branding project — a single-page 
                application that serves as my digital resume and project showcase. Every line of code was 
                written manually without the use of templates, frameworks, or page builders, demonstrating 
                a strong understanding of core web technologies.
            </p>
            <p>
                The site features a fixed sidebar navigation, animated skill bars, interactive project cards 
                with hover effects, a contact form, and full mobile responsiveness. The design follows a 
                bold black-and-yellow aesthetic with clean typography and strong visual hierarchy.
            </p>
        </div>

        <div class="detail-section">
            <h2>Tech Stack</h2>
            <p>The following technologies were used to build this project from the ground up:</p>
            <div class="tech-stack">
                <span class="tech-tag">HTML5</span>
                <span class="tech-tag">CSS3</span>
                <span class="tech-tag">JavaScript</span>
                <span class="tech-tag">Font Awesome 6</span>
                <span class="tech-tag">Google Fonts</span>
                <span class="tech-tag">CSS Grid</span>
                <span class="tech-tag">Flexbox</span>
                <span class="tech-tag">CSS Variables</span>
                <span class="tech-tag">CSS Animations</span>
                <span class="tech-tag">Responsive Design</span>
            </div>
            <div class="info-cards">
                <div class="info-card">
                    <i class="fas fa-palette"></i>
                    <h4>Design</h4>
                    <p>Custom UI/UX with bold visual identity</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-mobile-alt"></i>
                    <h4>Responsive</h4>
                    <p>Fully adaptive across all screen sizes</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-tachometer-alt"></i>
                    <h4>Performance</h4>
                    <p>No frameworks — lightweight & fast</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-universal-access"></i>
                    <h4>Accessible</h4>
                    <p>Semantic HTML with ARIA labels</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== 6. KEY FEATURES ========== -->
    <section class="project-details">
        <div class="detail-section">
            <h2>Key Features</h2>
            <ul>
                <li>Fixed sidebar navigation with hamburger menu toggle for mobile</li>
                <li>Smooth scroll navigation between all page sections</li>
                <li>Animated skill progress bars triggered on scroll into view</li>
                <li>Interactive project cards with hover overlay effects</li>
                <li>Dedicated project detail pages for each portfolio item</li>
                <li>Timeline-style layout for education and work experience</li>
                <li>Functional contact form with input validation</li>
                <li>Custom scrollbar styling matching the site theme</li>
                <li>Scroll-triggered reveal animations for content sections</li>
                <li>Social media integration with direct external links</li>
            </ul>
        </div>

        <div class="detail-section">
            <h2>Sections Included</h2>
            <ul>
                <li><strong>Home</strong> — Hero section with introduction, role tags, and stats</li>
                <li><strong>Biography</strong> — Detailed bio with contact info grid</li>
                <li><strong>Skills</strong> — Categorized bars (Programming, Web, DB, Tools)</li>
                <li><strong>Education & Experience</strong> — Dual-column timeline layout</li>
                <li><strong>Services</strong> — Grid of service offerings with icons</li>
                <li><strong>Projects</strong> — Filterable project card gallery with overlays</li>
                <li><strong>Contact</strong> — Split layout with info panel and form</li>
                <li><strong>Footer</strong> — Copyright and social media links</li>
            </ul>
        </div>
    </section>

    <!-- ========== 7. CHALLENGES ========== -->
    <section class="challenges-section">
        <h2>Challenges & Solutions</h2>
        <div class="challenge-item">
            <div class="challenge-block">
                <div class="challenge-label problem"><i class="fas fa-exclamation-circle"></i> Challenge</div>
                <p>Creating a fully responsive layout that works seamlessly from mobile to desktop without using any CSS framework like Bootstrap or Tailwind.</p>
            </div>
            <div class="challenge-block">
                <div class="challenge-label solution"><i class="fas fa-check-circle"></i> Solution</div>
                <p>Used a combination of CSS Grid and Flexbox with carefully planned media queries at three breakpoints (991px, 768px, 450px) to adapt every section independently.</p>
            </div>
        </div>
        <div class="challenge-item">
            <div class="challenge-block">
                <div class="challenge-label problem"><i class="fas fa-exclamation-circle"></i> Challenge</div>
                <p>Implementing smooth scroll-triggered animations for skill bars and content reveals without relying on external JavaScript libraries.</p>
            </div>
            <div class="challenge-block">
                <div class="challenge-label solution"><i class="fas fa-check-circle"></i> Solution</div>
                <p>Wrote custom vanilla JavaScript using the Intersection Observer API to detect when elements enter the viewport and trigger CSS class toggles for animations.</p>
            </div>
        </div>
        <div class="challenge-item">
            <div class="challenge-block">
                <div class="challenge-label problem"><i class="fas fa-exclamation-circle"></i> Challenge</div>
                <p>Building a fixed sidebar navigation that works as a slide-out drawer on mobile while remaining persistent on desktop, with proper z-index layering.</p>
            </div>
            <div class="challenge-block">
                <div class="challenge-label solution"><i class="fas fa-check-circle"></i> Solution</div>
                <p>Implemented a CSS transform-based slide mechanism with a JavaScript class toggle, paired with a semi-transparent overlay for mobile and body padding shift for desktop.</p>
            </div>
        </div>
        <div class="challenge-item">
            <div class="challenge-block">
                <div class="challenge-label problem"><i class="fas fa-exclamation-circle"></i> Challenge</div>
                <p>Maintaining consistent theming (colors, borders, typography) across the entire site without a preprocessor like Sass.</p>
            </div>
            <div class="challenge-block">
                <div class="challenge-label solution"><i class="fas fa-check-circle"></i> Solution</div>
                <p>Leveraged CSS custom properties (variables) defined in the <code>:root</code> selector, allowing centralized theme control and easy adjustments from a single location.</p>
            </div>
        </div>
    </section>

    <!-- ========== 8. CTA ========== -->
    <section class="project-cta">
        <div class="cta-box">
            <h2>Interested in <span>Working Together?</span></h2>
            <p>I'm actively seeking junior developer opportunities. If you like what you see and have a project or role in mind, let's connect.</p>
            <div class="cta-actions">
                <a href="/#contact" class="btn-primary"><i class="fas fa-envelope"></i> Get In Touch</a>
                <a href="/" class="btn-outline"><i class="fas fa-arrow-left"></i> View All Projects</a>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="project-footer">
        <p>&copy; <span id="year"></span> <span>Justin Plaatjies</span>. All Rights Reserved.</p>
        <div class="footer-socials">
            <a href="https://github.com/Justinsimplyis" target="_blank" rel="noopener" aria-label="GitHub"><i class="fab fa-github"></i></a>
            <a href="https://linkedin.com/in/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="mailto:j.plaatjies08@gmail.com" aria-label="Email"><i class="fas fa-envelope"></i></a>
        </div>
    </footer>

    <script>
        // Dynamic year
        document.getElementById('year').textContent = new Date().getFullYear();

        // ========== IMAGE LIGHTBOX ==========
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxCaption = document.getElementById('lightbox-caption');
        const lightboxCounter = document.getElementById('lightbox-counter');
        const lightboxClose = document.getElementById('lightbox-close');
        const lightboxPrev = document.getElementById('lightbox-prev');
        const lightboxNext = document.getElementById('lightbox-next');

        let lightboxImages = [];
        let currentIndex = 0;

        function collectImages() {
            lightboxImages = [];
            document.querySelectorAll('[data-lightbox]').forEach(function(el) {
                let img = el.tagName === 'IMG' ? el : el.querySelector('img');
                if (img && img.src) {
                    lightboxImages.push({ src: img.src, caption: el.getAttribute('data-caption') || '' });
                }
            });
        }

        function openLightbox(index) {
            collectImages();
            if (index < 0) index = 0;
            if (index >= lightboxImages.length) index = lightboxImages.length - 1;
            currentIndex = index;
            showImage();
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }

        function showImage() {
            let item = lightboxImages[currentIndex];
            lightboxImg.src = item.src;
            lightboxImg.alt = item.caption;
            lightboxCaption.textContent = item.caption;
            lightboxCounter.textContent = (currentIndex + 1) + ' / ' + lightboxImages.length;
        }

        document.addEventListener('click', function(e) {
            let target = e.target.closest('[data-lightbox]');
            if (target) {
                e.preventDefault();
                collectImages();
                for (let i = 0; i < lightboxImages.length; i++) {
                    if (lightboxImages[i].src === target.querySelector('img').src) { openLightbox(i); return; }
                }
                openLightbox(0);
            }
        });

        lightboxClose.addEventListener('click', closeLightbox);
        lightboxPrev.addEventListener('click', () => { currentIndex = (currentIndex - 1 + lightboxImages.length) % lightboxImages.length; showImage(); });
        lightboxNext.addEventListener('click', () => { currentIndex = (currentIndex + 1) % lightboxImages.length; showImage(); });
        lightbox.addEventListener('click', function(e) { if (e.target === lightbox) closeLightbox(); });

        // ========== VIDEO LIGHTBOX ==========
        const videoLightbox = document.getElementById('video-lightbox');
        const videoLightboxWrapper = document.getElementById('video-lightbox-wrapper');
        const videoLightboxClose = document.getElementById('video-lightbox-close');
        const videoPlaceholder = document.getElementById('video-placeholder');
        const openVideoBtn = document.getElementById('open-video-btn');

        // SET YOUR YOUTUBE OR MP4 URL HERE
        const VIDEO_URL = ''; 

        function openVideoLightbox() {
            if (!VIDEO_URL) {
                document.getElementById('video-section').scrollIntoView({ behavior: 'smooth' });
                return;
            }
            let isYoutube = VIDEO_URL.indexOf('youtube') !== -1 || VIDEO_URL.indexOf('youtu.be') !== -1;
            let embedUrl = VIDEO_URL;

            if (isYoutube) {
                if (embedUrl.indexOf('watch?v=') !== -1) embedUrl = embedUrl.replace('watch?v=', 'embed/') + '?autoplay=1';
                else if (embedUrl.indexOf('youtu.be/') !== -1) { let id = embedUrl.split('youtu.be/')[1].split('?')[0]; embedUrl = 'https://www.youtube.com/embed/' + id + '?autoplay=1'; }
                else if (embedUrl.indexOf('embed') === -1) embedUrl += '?autoplay=1';
                videoLightboxWrapper.innerHTML = `<iframe src="${embedUrl}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            } else {
                videoLightboxWrapper.innerHTML = `<video controls autoplay><source src="${VIDEO_URL}" type="video/mp4">Your browser does not support the video tag.</video>`;
            }
            videoLightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeVideoLightbox() {
            videoLightbox.classList.remove('active');
            videoLightboxWrapper.innerHTML = '';
            document.body.style.overflow = '';
        }

        openVideoBtn.addEventListener('click', openVideoLightbox);
        videoPlaceholder.addEventListener('click', openVideoLightbox);
        videoLightboxClose.addEventListener('click', closeVideoLightbox);
        videoLightbox.addEventListener('click', function(e) { if (e.target === videoLightbox) closeVideoLightbox(); });

        // Global keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            let vActive = videoLightbox.classList.contains('active');
            let iActive = lightbox.classList.contains('active');
            
            if (vActive) { if (e.key === 'Escape') closeVideoLightbox(); return; }
            if (!iActive) return;
            
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') { currentIndex = (currentIndex - 1 + lightboxImages.length) % lightboxImages.length; showImage(); }
            if (e.key === 'ArrowRight') { currentIndex = (currentIndex + 1) % lightboxImages.length; showImage(); }
        });
    </script>
</body>
</html>
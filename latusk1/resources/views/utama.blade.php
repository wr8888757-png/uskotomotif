<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Toko Printer</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <!-- Favicons -->
    <link href="/assets/img/favicon.png" rel="icon">
    <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <!-- Automotive Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <!-- Vendor CSS Files -->
    <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <!-- Template Main CSS File -->
    <link href="/assets/css/style.css" rel="stylesheet">

    <style>
        /* ===== CSS VARIABLES - AUTOMOTIVE THEME ===== */
        :root {
            --carbon: #0a0a0f;
            --dark-steel: #111118;
            --steel: #1a1a2e;
            --chrome: #c8d6e5;
            --chrome-dim: #7f8fa6;
            --racing-red: #e63946;
            --racing-orange: #ff6b35;
            --neon-blue: #00d4ff;
            --electric-yellow: #ffd60a;
            --exhaust: #2d2d44;
            --panel: rgba(255,255,255,0.03);
            --panel-border: rgba(0,212,255,0.15);
            --glow-red: 0 0 20px rgba(230,57,70,0.6), 0 0 60px rgba(230,57,70,0.2);
            --glow-blue: 0 0 20px rgba(0,212,255,0.6), 0 0 60px rgba(0,212,255,0.2);
            --glow-orange: 0 0 20px rgba(255,107,53,0.6);
        }

        /* ===== GLOBAL RESET & BASE ===== */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background-color: var(--carbon);
            color: var(--chrome);
            overflow-x: hidden;
            cursor: none;
        }

        /* ===== CUSTOM CURSOR ===== */
        .cursor-dot {
            width: 8px;
            height: 8px;
            background: var(--racing-red);
            border-radius: 50%;
            position: fixed;
            top: 0; left: 0;
            pointer-events: none;
            z-index: 99999;
            transition: transform 0.1s ease;
            box-shadow: var(--glow-red);
        }

        .cursor-ring {
            width: 36px;
            height: 36px;
            border: 2px solid var(--neon-blue);
            border-radius: 50%;
            position: fixed;
            top: 0; left: 0;
            pointer-events: none;
            z-index: 99998;
            transition: transform 0.15s ease, width 0.2s, height 0.2s, border-color 0.2s;
            box-shadow: var(--glow-blue);
        }

        body:hover .cursor-dot, body:hover .cursor-ring {
            opacity: 1;
        }

        /* ===== NOISE TEXTURE OVERLAY ===== */
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9998;
            opacity: 0.4;
        }

        /* ===== SCAN LINE EFFECT ===== */
        body::after {
            content: '';
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(0,0,0,0.03) 2px,
                rgba(0,0,0,0.03) 4px
            );
            pointer-events: none;
            z-index: 9997;
        }

        /* ===== HEADER ===== */
        #header {
            background: rgba(10, 10, 15, 0.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,212,255,0.2);
            padding: 12px 0;
            transition: all 0.4s ease;
            box-shadow: 0 2px 40px rgba(0,0,0,0.8);
        }

        #header::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 100%; height: 1px;
            background: linear-gradient(90deg, transparent, var(--neon-blue), var(--racing-red), var(--neon-blue), transparent);
            animation: scanLine 3s linear infinite;
        }

        @keyframes scanLine {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .logo h1 a {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: 1.6rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            background: linear-gradient(135deg, var(--neon-blue), var(--racing-red));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            position: relative;
        }

        .logo h1 a::after {
            content: 'TOKO PRINTER';
            position: absolute;
            top: 0; left: 0;
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: 1.6rem;
            letter-spacing: 3px;
            background: linear-gradient(135deg, var(--neon-blue), var(--racing-red));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: blur(8px);
            opacity: 0.5;
            animation: logoGlow 2s ease-in-out infinite alternate;
        }

        @keyframes logoGlow {
            from { filter: blur(8px); opacity: 0.3; }
            to { filter: blur(12px); opacity: 0.7; }
        }

        /* ===== NAVBAR ===== */
        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar a.nav-link {
            font-family: 'Orbitron', monospace;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--chrome-dim) !important;
            padding: 8px 16px;
            position: relative;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .navbar a.nav-link::before {
            content: '';
            position: absolute;
            bottom: 0; left: 50%;
            transform: translateX(-50%);
            width: 0; height: 2px;
            background: linear-gradient(90deg, var(--neon-blue), var(--racing-red));
            transition: width 0.3s ease;
        }

        .navbar a.nav-link:hover {
            color: var(--neon-blue) !important;
            text-shadow: 0 0 10px var(--neon-blue);
        }

        .navbar a.nav-link:hover::before {
            width: 100%;
        }

        .navbar a.getstarted {
            font-family: 'Orbitron', monospace;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--carbon) !important;
            background: linear-gradient(135deg, var(--racing-red), var(--racing-orange));
            padding: 10px 20px;
            border-radius: 2px;
            clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .navbar a.getstarted::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.4s ease;
        }

        .navbar a.getstarted:hover::before {
            left: 100%;
        }

        .navbar a.getstarted:hover {
            box-shadow: var(--glow-red);
            transform: translateY(-2px);
        }

        .navbar a.btn-info.getstarted {
            background: linear-gradient(135deg, var(--neon-blue), #0099cc) !important;
            color: var(--carbon) !important;
        }

        .navbar a.btn-info.getstarted:hover {
            box-shadow: var(--glow-blue);
        }

        /* Dropdown */
        .navbar .dropdown-menu {
            background: var(--dark-steel);
            border: 1px solid var(--panel-border);
            border-radius: 4px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.8), var(--glow-blue);
            min-width: 220px;
        }

        .navbar .dropdown-menu li.p-2 {
            color: var(--chrome);
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
        }

        .navbar .dropdown-menu a {
            color: var(--neon-blue) !important;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 6px 12px;
            display: block;
            transition: all 0.2s;
        }

        .navbar .dropdown-menu a:hover {
            background: rgba(0,212,255,0.1);
            padding-left: 20px;
        }

        /* ===== HERO SECTION ===== */
        #hero {
            min-height: 100vh;
            background: var(--carbon);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding-top: 80px;
        }

        /* Animated racing stripes background */
        #hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 200%; height: 100%;
            background:
                linear-gradient(105deg, transparent 40%, rgba(0,212,255,0.03) 40%, rgba(0,212,255,0.03) 41%, transparent 41%),
                linear-gradient(105deg, transparent 55%, rgba(230,57,70,0.04) 55%, rgba(230,57,70,0.04) 57%, transparent 57%),
                linear-gradient(105deg, transparent 70%, rgba(255,107,53,0.03) 70%, rgba(255,107,53,0.03) 71%, transparent 71%);
            animation: racingStripes 8s linear infinite;
        }

        @keyframes racingStripes {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        /* Radial glow center */
        #hero::after {
            content: '';
            position: absolute;
            top: 50%; left: 30%;
            transform: translate(-50%, -50%);
            width: 800px; height: 800px;
            background: radial-gradient(circle, rgba(230,57,70,0.06) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Grid lines */
        .hero-grid {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-image:
                linear-gradient(rgba(0,212,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,212,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 40%, transparent 100%);
        }

        /* Speedometer rings */
        .hero-rings {
            position: absolute;
            right: -100px;
            top: 50%;
            transform: translateY(-50%);
            width: 600px; height: 600px;
            pointer-events: none;
        }

        .ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
        }

        .ring-1 {
            width: 580px; height: 580px;
            border-color: rgba(0,212,255,0.06);
            animation: rotateSlow 20s linear infinite;
        }

        .ring-2 {
            width: 460px; height: 460px;
            border-color: rgba(230,57,70,0.08);
            border-style: dashed;
            animation: rotateSlow 15s linear infinite reverse;
        }

        .ring-3 {
            width: 340px; height: 340px;
            border-color: rgba(255,107,53,0.1);
            animation: rotateSlow 10s linear infinite;
        }

        .ring-4 {
            width: 200px; height: 200px;
            border-color: rgba(0,212,255,0.15);
            animation: rotateSlow 6s linear infinite reverse;
        }

        @keyframes rotateSlow {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        #hero h1 {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: clamp(2rem, 4vw, 3.5rem);
            line-height: 1.1;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #fff;
            margin-bottom: 20px;
        }

        #hero h1 span.highlight {
            display: block;
            background: linear-gradient(135deg, var(--racing-red), var(--racing-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 0 20px rgba(230,57,70,0.4));
        }

        #hero h2 {
            font-family: 'Rajdhani', sans-serif;
            font-size: clamp(1rem, 2vw, 1.3rem);
            font-weight: 500;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--chrome-dim);
            margin-bottom: 40px;
        }

        .btn-get-started {
            font-family: 'Orbitron', monospace;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--carbon) !important;
            background: linear-gradient(135deg, var(--racing-red), var(--racing-orange));
            padding: 16px 40px;
            display: inline-block;
            clip-path: polygon(16px 0%, 100% 0%, calc(100% - 16px) 100%, 0% 100%);
            text-decoration: none;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-get-started::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s ease;
        }

        .btn-get-started:hover::before {
            left: 100%;
        }

        .btn-get-started:hover {
            box-shadow: var(--glow-red), 0 8px 30px rgba(230,57,70,0.4);
            transform: translateY(-3px) scale(1.02);
        }

        /* Speed gauge decoration */
        .hero-speed-label {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.7rem;
            letter-spacing: 3px;
            color: var(--neon-blue);
            text-transform: uppercase;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hero-speed-label::before {
            content: '';
            display: block;
            width: 30px; height: 1px;
            background: var(--neon-blue);
            box-shadow: 0 0 6px var(--neon-blue);
        }

        /* Animated RPM bar */
        .rpm-bar {
            display: flex;
            gap: 3px;
            margin-bottom: 30px;
        }

        .rpm-seg {
            height: 4px;
            flex: 1;
            border-radius: 2px;
            animation: rpmPulse 1.5s ease-in-out infinite;
        }

        .rpm-seg:nth-child(-n+5) { background: var(--neon-blue); }
        .rpm-seg:nth-child(n+6):nth-child(-n+8) { background: var(--electric-yellow); }
        .rpm-seg:nth-child(n+9) { background: var(--racing-red); }

        @keyframes rpmPulse {
            0%, 100% { opacity: 0.3; transform: scaleY(1); }
            50% { opacity: 1; transform: scaleY(1.5); }
        }

        .rpm-seg:nth-child(1) { animation-delay: 0s; }
        .rpm-seg:nth-child(2) { animation-delay: 0.1s; }
        .rpm-seg:nth-child(3) { animation-delay: 0.2s; }
        .rpm-seg:nth-child(4) { animation-delay: 0.3s; }
        .rpm-seg:nth-child(5) { animation-delay: 0.4s; }
        .rpm-seg:nth-child(6) { animation-delay: 0.5s; }
        .rpm-seg:nth-child(7) { animation-delay: 0.6s; }
        .rpm-seg:nth-child(8) { animation-delay: 0.7s; }
        .rpm-seg:nth-child(9) { animation-delay: 0.8s; }
        .rpm-seg:nth-child(10) { animation-delay: 0.9s; }

        .hero-img {
            position: relative;
            z-index: 2;
        }

        .hero-img img {
            filter: drop-shadow(0 0 40px rgba(0,212,255,0.3)) drop-shadow(0 20px 60px rgba(0,0,0,0.8));
            animation: heroFloat 4s ease-in-out infinite;
        }

        @keyframes heroFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(1deg); }
        }

        /* Stats row in hero */
        .hero-stats {
            display: flex;
            gap: 30px;
            margin-top: 40px;
        }

        .stat-item {
            font-family: 'Orbitron', monospace;
            text-align: center;
        }

        .stat-num {
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--neon-blue);
            display: block;
            line-height: 1;
            text-shadow: 0 0 20px rgba(0,212,255,0.5);
        }

        .stat-label {
            font-size: 0.55rem;
            letter-spacing: 2px;
            color: var(--chrome-dim);
            text-transform: uppercase;
        }

        /* ===== SECTION TITLE ===== */
        .section-title {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
        }

        .section-title h2 {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: clamp(1.8rem, 4vw, 3rem);
            text-transform: uppercase;
            letter-spacing: 4px;
            color: #fff;
            position: relative;
            display: inline-block;
        }

        .section-title h2::before {
            content: attr(data-text);
            position: absolute;
            top: 0; left: 0;
            color: transparent;
            -webkit-text-stroke: 1px rgba(0,212,255,0.3);
            z-index: -1;
            filter: blur(2px);
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px; left: 50%;
            transform: translateX(-50%);
            width: 60%; height: 2px;
            background: linear-gradient(90deg, transparent, var(--neon-blue), var(--racing-red), transparent);
        }

        .section-title p {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--chrome-dim);
            margin-top: 20px;
        }

        /* ===== PORTFOLIO SECTION ===== */
        .portfolio {
            background: var(--dark-steel);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .portfolio::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background:
                radial-gradient(ellipse at 0% 50%, rgba(0,212,255,0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 100% 50%, rgba(230,57,70,0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        /* Filter buttons */
        #portfolio-flters {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        #portfolio-flters li {
            font-family: 'Orbitron', monospace;
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--chrome-dim);
            padding: 10px 24px;
            border: 1px solid var(--panel-border);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
            background: var(--panel);
        }

        #portfolio-flters li::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--neon-blue), var(--racing-red));
            opacity: 0;
            transition: opacity 0.3s;
        }

        #portfolio-flters li:hover,
        #portfolio-flters li.filter-active {
            color: var(--carbon);
            text-shadow: none;
        }

        #portfolio-flters li:hover::before,
        #portfolio-flters li.filter-active::before {
            opacity: 1;
        }

        #portfolio-flters li span {
            position: relative;
            z-index: 1;
        }

        /* Portfolio items */
        .portfolio-item {
            margin-bottom: 30px;
        }

        .portfolio-wrap {
            position: relative;
            overflow: hidden;
            background: var(--exhaust);
            border: 1px solid var(--panel-border);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 20px 100%, 0 calc(100% - 20px));
        }

        .portfolio-wrap::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 3px;
            background: linear-gradient(90deg, var(--neon-blue), var(--racing-red));
            z-index: 3;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .portfolio-wrap::after {
            content: '';
            position: absolute;
            top: -2px; right: -2px;
            width: 24px; height: 24px;
            border-top: 2px solid var(--neon-blue);
            border-right: 2px solid var(--neon-blue);
            z-index: 4;
            transition: all 0.3s ease;
        }

        .portfolio-wrap:hover {
            transform: translateY(-8px);
            border-color: rgba(0,212,255,0.4);
            box-shadow: 0 20px 60px rgba(0,0,0,0.6), var(--glow-blue);
        }

        .portfolio-wrap:hover::before {
            transform: scaleX(1);
        }

        .portfolio-wrap img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            filter: saturate(0.8) brightness(0.9);
        }

        .portfolio-wrap:hover img {
            transform: scale(1.08);
            filter: saturate(1.1) brightness(1);
        }

        .portfolio-info {
            position: absolute;
            bottom: 0; left: 0;
            width: 100%;
            padding: 20px;
            background: linear-gradient(to top, rgba(10,10,15,0.97) 0%, rgba(10,10,15,0.7) 60%, transparent 100%);
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.4s ease;
        }

        .portfolio-wrap:hover .portfolio-info {
            transform: translateY(0);
            opacity: 1;
        }

        .portfolio-info h4 {
            font-family: 'Orbitron', monospace;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #fff;
            margin-bottom: 4px;
        }

        .portfolio-info p {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.75rem;
            letter-spacing: 2px;
            color: var(--neon-blue);
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        .portfolio-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .portfolio-links a,
        .portfolio-links .btn-primary {
            font-family: 'Orbitron', monospace !important;
            font-size: 0.6rem !important;
            font-weight: 700 !important;
            letter-spacing: 2px !important;
            text-transform: uppercase;
            padding: 8px 16px !important;
            border-radius: 0 !important;
            clip-path: polygon(6px 0%, 100% 0%, calc(100% - 6px) 100%, 0% 100%);
            transition: all 0.3s ease !important;
            border: none !important;
            cursor: pointer;
        }

        .portfolio-links a {
            color: var(--carbon) !important;
            background: linear-gradient(135deg, var(--neon-blue), #0099cc) !important;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .portfolio-links a:hover {
            box-shadow: var(--glow-blue) !important;
            transform: translateY(-2px);
        }

        .portfolio-links .btn.btn-primary {
            background: linear-gradient(135deg, var(--racing-red), var(--racing-orange)) !important;
            color: var(--carbon) !important;
            font-family: 'Orbitron', monospace !important;
            font-size: 0.6rem !important;
        }

        .portfolio-links .btn.btn-primary:hover {
            box-shadow: var(--glow-red) !important;
            transform: translateY(-2px);
        }

        /* ===== MODAL ===== */
        .modal-content {
            background: var(--dark-steel);
            border: 1px solid var(--panel-border);
            border-radius: 0;
            clip-path: polygon(0 0, calc(100% - 24px) 0, 100% 24px, 100% 100%, 24px 100%, 0 calc(100% - 24px));
            box-shadow: 0 0 60px rgba(0,0,0,0.9), var(--glow-blue);
        }

        .modal-header {
            background: linear-gradient(135deg, rgba(0,212,255,0.1), rgba(230,57,70,0.1));
            border-bottom: 1px solid var(--panel-border);
            padding: 20px 24px;
        }

        .modal-title {
            font-family: 'Orbitron', monospace;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--neon-blue);
        }

        .btn-close {
            filter: invert(1);
        }

        .modal-body {
            background: var(--dark-steel);
        }

        .modal-body .card {
            background: rgba(0,0,0,0.3);
            border: 1px solid var(--panel-border);
            border-radius: 0;
        }

        .modal-body .card-title {
            font-family: 'Orbitron', monospace;
            font-size: 0.8rem;
            letter-spacing: 2px;
            color: var(--neon-blue);
            text-transform: uppercase;
        }

        .modal-body .card-text {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            color: var(--chrome);
        }

        .modal-body .card-text b,
        .modal-body .card-text strong {
            color: var(--electric-yellow);
        }

        .modal-footer {
            border-top: 1px solid var(--panel-border);
            background: rgba(0,0,0,0.2);
        }

        .modal-footer .btn-secondary {
            font-family: 'Orbitron', monospace;
            font-size: 0.65rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: transparent;
            border: 1px solid var(--chrome-dim);
            color: var(--chrome-dim);
            border-radius: 0;
            padding: 10px 20px;
            clip-path: polygon(6px 0%, 100% 0%, calc(100% - 6px) 100%, 0% 100%);
            transition: all 0.3s;
        }

        .modal-footer .btn-secondary:hover {
            border-color: var(--chrome);
            color: var(--chrome);
        }

        .modal-footer .btn-primary {
            font-family: 'Orbitron', monospace !important;
            font-size: 0.65rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: linear-gradient(135deg, var(--racing-red), var(--racing-orange)) !important;
            border: none !important;
            color: var(--carbon) !important;
            border-radius: 0;
            padding: 10px 24px;
            clip-path: polygon(6px 0%, 100% 0%, calc(100% - 6px) 100%, 0% 100%);
            transition: all 0.3s;
        }

        .modal-footer .btn-primary:hover {
            box-shadow: var(--glow-red);
            transform: translateY(-2px);
        }

        /* Form inputs in modal */
        .form-control {
            background: rgba(0,0,0,0.4) !important;
            border: 1px solid var(--panel-border) !important;
            border-radius: 0 !important;
            color: var(--chrome) !important;
            font-family: 'Share Tech Mono', monospace !important;
            padding: 14px 16px !important;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--neon-blue) !important;
            box-shadow: 0 0 0 2px rgba(0,212,255,0.2) !important;
            background: rgba(0,212,255,0.05) !important;
        }

        .form-floating label {
            color: var(--chrome-dim);
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: 2px;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        /* ===== FOOTER ===== */
        #footer {
            background: var(--carbon);
            border-top: 1px solid var(--panel-border);
            padding: 30px 0;
            position: relative;
        }

        #footer::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 1px;
            background: linear-gradient(90deg, transparent, var(--racing-red), var(--neon-blue), var(--racing-orange), transparent);
        }

        .copyright {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.8rem;
            letter-spacing: 2px;
            color: var(--chrome-dim);
        }

        .copyright strong {
            color: var(--neon-blue);
        }

        .credits {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.85rem;
            color: var(--chrome-dim);
            margin-top: 4px;
        }

        .credits a {
            color: var(--racing-red) !important;
            text-decoration: none;
            transition: color 0.3s;
        }

        .credits a:hover {
            color: var(--racing-orange) !important;
        }

        .footer-links {
            display: flex;
            gap: 20px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .footer-links a {
            font-family: 'Orbitron', monospace;
            font-size: 0.6rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--chrome-dim) !important;
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer-links a:hover {
            color: var(--neon-blue) !important;
            text-shadow: 0 0 8px var(--neon-blue);
        }

        /* ===== BACK TO TOP ===== */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--racing-red), var(--racing-orange));
            color: var(--carbon) !important;
            text-decoration: none;
            clip-path: polygon(10px 0%, 100% 0%, calc(100% - 10px) 100%, 0% 100%);
            z-index: 9996;
            transition: all 0.3s ease;
            font-family: 'Orbitron', monospace;
            font-size: 0.5rem;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .back-to-top:hover {
            box-shadow: var(--glow-red);
            transform: translateY(-4px);
        }

        /* ===== LOADING ANIMATION ===== */
        .page-loader {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: var(--carbon);
            z-index: 99999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-text {
            font-family: 'Orbitron', monospace;
            font-size: 1.2rem;
            font-weight: 900;
            letter-spacing: 6px;
            text-transform: uppercase;
            background: linear-gradient(135deg, var(--neon-blue), var(--racing-red));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 24px;
        }

        .loader-bar-wrap {
            width: 280px;
            height: 3px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--panel-border);
            overflow: hidden;
        }

        .loader-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--neon-blue), var(--racing-red));
            animation: loadBar 1.5s ease-out forwards;
            box-shadow: var(--glow-red);
        }

        @keyframes loadBar {
            from { width: 0; }
            to { width: 100%; }
        }

        .loader-sub {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 3px;
            color: var(--chrome-dim);
            margin-top: 12px;
            text-transform: uppercase;
        }

        /* ===== PARTICLE EFFECT ===== */
        .particle {
            position: fixed;
            pointer-events: none;
            width: 4px; height: 4px;
            border-radius: 50%;
            z-index: 9990;
            animation: particleFade 1s ease-out forwards;
        }

        @keyframes particleFade {
            0% { opacity: 1; transform: scale(1); }
            100% { opacity: 0; transform: scale(0) translateY(-30px); }
        }

        /* ===== GLITCH TEXT EFFECT ===== */
        .glitch {
            position: relative;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            font-family: inherit;
            font-size: inherit;
            font-weight: inherit;
        }

        .glitch::before {
            color: var(--neon-blue);
            animation: glitch1 3s infinite;
            clip-path: polygon(0 0, 100% 0, 100% 45%, 0 45%);
            opacity: 0.7;
        }

        .glitch::after {
            color: var(--racing-red);
            animation: glitch2 3s infinite;
            clip-path: polygon(0 55%, 100% 55%, 100% 100%, 0 100%);
            opacity: 0.7;
        }

        @keyframes glitch1 {
            0%, 90%, 100% { transform: translate(0); }
            92% { transform: translate(-3px, 1px); }
            94% { transform: translate(3px, -1px); }
            96% { transform: translate(-2px, 2px); }
        }

        @keyframes glitch2 {
            0%, 90%, 100% { transform: translate(0); }
            92% { transform: translate(3px, -1px); }
            94% { transform: translate(-3px, 1px); }
            96% { transform: translate(2px, -2px); }
        }

        /* ===== MOBILE NAV ===== */
        @media (max-width: 991px) {
            .navbar .dropdown-menu {
                position: static;
                border: none;
                background: transparent;
                box-shadow: none;
            }
        }

        /* ===== USER INFO BADGE ===== */
        .text-primary.fw-bold {
            font-family: 'Share Tech Mono', monospace !important;
            color: var(--neon-blue) !important;
            font-size: 0.8rem;
        }

        /* Dropdown toggle */
        .navbar .dropdown-toggle {
            font-family: 'Orbitron', monospace;
            font-size: 0.65rem;
            letter-spacing: 1px;
            color: var(--chrome-dim) !important;
            text-decoration: none;
        }

        .bg-info {
            background: rgba(0,212,255,0.1) !important;
            color: var(--neon-blue) !important;
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.75rem;
            letter-spacing: 2px;
        }

        .btn-outline-success {
            font-family: 'Orbitron', monospace !important;
            font-size: 0.6rem !important;
            letter-spacing: 2px !important;
            border-color: var(--neon-blue) !important;
            color: var(--neon-blue) !important;
            border-radius: 0 !important;
            clip-path: polygon(6px 0%, 100% 0%, calc(100% - 6px) 100%, 0% 100%);
            padding: 8px 18px !important;
            transition: all 0.3s !important;
        }

        .btn-outline-success:hover {
            background: var(--neon-blue) !important;
            color: var(--carbon) !important;
            box-shadow: var(--glow-blue) !important;
        }

        /* ===== CARD IMG ===== */
        .card-img-top {
            max-height: 200px;
            object-fit: cover;
            filter: brightness(0.9);
        }
    </style>
</head>

<body>
    <!-- Custom Cursor -->
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <!-- Page Loader -->
    <div class="page-loader" id="pageLoader">
        <div class="loader-text">TurboParts Garage</div>
        <div class="loader-bar-wrap">
            <div class="loader-bar"></div>
        </div>
        <div class="loader-sub">Initializing System...</div>
    </div>

    <!--======= Header =======-->
    <header id="header" class="fixed-top d-flex align-items-center">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo">
                <h1><a href="/">TurboParts Garage</a></h1>
            </div>
            <nav id="navbar" class="navbar">
                <ul>
                    <li><a class="nav-link scrollto active" href="/">Home</a></li>
                    <li><a class="nav-link scrollto active" href="#produk">Produk</a></li>
                    @if(!Auth::check())
                        <li><a class="getstarted scrollto" href="/admin">Login</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <b class="text-primary">{{ Auth::user()->email }}</b>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="p-2 bg-info text-bold">Level: {{ Auth::user()->role }}</li>
                                <li class="p-2 text-bold"><a href="/admin">Panel Dashboard</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li class="p-2">
                                    <form method="post" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="btn btn-outline-success" type="submit">Log Out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endif
                    @if(!Auth::check())
                        <li><a class="getstarted scrollto btn btn-info" href="/register">Register</a></li>
                    @endif
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->
        </div>
    </header><!-- End Header -->

    <!-- ======= Hero Section ======= -->
    <section id="hero" class="d-flex align-items-center">
        <div class="hero-grid"></div>
        <div class="hero-rings">
            <div class="ring ring-1"></div>
            <div class="ring ring-2"></div>
            <div class="ring ring-3"></div>
            <div class="ring ring-4"></div>
        </div>
        <div class="container" style="position:relative;z-index:2;">
            <div class="row">
                <div class="col-lg-6 pt-5 pt-lg-0 order-2 order-lg-1 d-flex flex-column justify-content-center">
                    <div class="hero-speed-label" data-aos="fade-right">PRECISION PRINTING TECHNOLOGY</div>
                    <div class="rpm-bar" data-aos="fade-right" data-aos-delay="200">
                        <div class="rpm-seg"></div><div class="rpm-seg"></div><div class="rpm-seg"></div>
                        <div class="rpm-seg"></div><div class="rpm-seg"></div><div class="rpm-seg"></div>
                        <div class="rpm-seg"></div><div class="rpm-seg"></div><div class="rpm-seg"></div>
                        <div class="rpm-seg"></div>
                    </div>
                    <h1 data-aos="fade-up" data-aos-delay="100">
                        <span>Cetak</span>
                        <span class="highlight">Kenanganmu</span>
                        <span>Dengan Bengkel Kami</span>
                    </h1>
                    <h2 data-aos="fade-up" data-aos-delay="400">bengkel Terbaik dan Berkualitas</h2>
                    <div data-aos="fade-up" data-aos-delay="800">
                        <a href="/admin" class="btn-get-started scrollto">Ayo Gabung</a>
                    </div>
                    <div class="hero-stats" data-aos="fade-up" data-aos-delay="1000">
                        <div class="stat-item">
                            <span class="stat-num" data-count="500">0</span>
                            <span class="stat-label">Products</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-num" data-count="99">0</span>
                            <span class="stat-label">% Quality</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-num" data-count="24">0</span>
                            <span class="stat-label">Hr Service</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="fade-left" data-aos-delay="200">
                    <img src="assets/img/pp.png" class="img-fluid animated" alt="">
                </div>
            </div>
        </div>
    </section><!-- End Hero -->

    <main id="main">
        <!-- ======= Portfolio Section ======= -->
        <section id="produk" class="portfolio">
            <div class="container">
                <div class="section-title" data-aos="fade-up">
                    <h2 data-text="Produk Printer">Produk TurboParts Garage</h2>
                    <p>Cari Sesuai Keperluan Kendaraan    Mu</p>
                </div>
                <div class="row" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-12 d-flex justify-content-center">
                        <ul id="portfolio-flters">
                            <li data-filter="*" class="filter-active"><span>All</span></li>
                            @foreach($produk as $p)
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="400">
                    @foreach($produk as $p)
                        <div class="col-lg-4 col-md-6 portfolio-item {{ $p->nama }}">
                            <div class="portfolio-wrap">
                                <img src="{{ asset('storage/' . $p->image) }}"
                                    class="img-fluid" alt="{{ $p->nama }}" width="400px" height="600px">
                                <div class="portfolio-info">
                                    <h4>{{ $p->nama }}</h4>
                                    <p>{{ $p->tipe }}</p>
                                    <div class="portfolio-links">
                                        <a href="storage/{{ $p->image }}" data-gallery="portfolioGallery"
                                            class="portfolio-lightbox"
                                            title="{{ $p->nama.' '.$p->tipe }}"><i class="bx bx-plus"></i>SHOW</a>

                                        |

                                        @if(Auth::check() && Auth::user()->role=='Guest')
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#ModalTambahpembelian{{ $p->kode }}" title="Pesan"><i
                                                    class="bx bx-link"></i>BELI SEKARANG</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Tambah Pembelian -->
                        <div class="modal fade" id="ModalTambahpembelian{{ $p->kode }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pembelian</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body clearfix">
                                        <div class="card">
                                            <img src="storage/{{ $p->image }}" class="card-img-top" alt="{{ $p->nama }}">
                                            <div class="card-body">
                                                <h5 class="card-title">Deskripsi :</h5>
                                                <p class="card-text">Tipe : {{ $p->tipe }}</p>
                                                <p class="card-text">Jenis : {{ $p->jenis }}</p>
                                                <p class="card-text">Harga : Rp.{{ $p->harga }}</p>
                                                <p class="card-text">Stok : {{ $p->stok }}</p>
                                                <form action="/pembelian/storeinput" method="post" class="form-floating">
                                                    @csrf
                                                    <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                                    <input type="hidden" name="harga" value="{{ $p->harga }}">
                                                    <label for="floatingInputValue">Banyak Pembelian</label>
                                                    <div class="form-floating p-1">
                                                        <input type="text" name="banyak" required="required" class="form-control">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Beli</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section><!-- End Portfolio Section -->
    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-lg-6 text-lg-left text-center">
                    <div class="copyright">
                        &copy; Copyright <strong>Zulfahrizal</strong>. All Rights Reserved
                    </div>
                    <div class="credits">
                        Designed by <a href="https://rpl-tamsis2jakarta.webnode.page/">RPL Tamsis 2</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="footer-links text-lg-right text-center pt-2 pt-lg-0">
                        <a href="/" class="scrollto">Home</a>
                        <a href="#produk" class="scrollto">Produk</a>
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms of Use</a>
                    </nav>
                </div>
            </div>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short">UP</i>
    </a>

    <!-- Vendor JS Files -->
    <script src="/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="/assets/vendor/aos/aos.js"></script>
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="/assets/vendor/php-email-form/validate.js"></script>
    <!-- Template Main JS File -->
    <script src="/assets/js/main.js"></script>

    <script>
        // ===== PAGE LOADER =====
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('pageLoader').classList.add('hidden');
            }, 1600);
        });

        // ===== CUSTOM CURSOR =====
        const dot = document.getElementById('cursorDot');
        const ring = document.getElementById('cursorRing');
        let mouseX = 0, mouseY = 0;
        let ringX = 0, ringY = 0;

        document.addEventListener('mousemove', function(e) {
            mouseX = e.clientX;
            mouseY = e.clientY;
            dot.style.transform = `translate(${mouseX - 4}px, ${mouseY - 4}px)`;
        });

        function animateRing() {
            ringX += (mouseX - ringX) * 0.12;
            ringY += (mouseY - ringY) * 0.12;
            ring.style.transform = `translate(${ringX - 18}px, ${ringY - 18}px)`;
            requestAnimationFrame(animateRing);
        }
        animateRing();

        document.querySelectorAll('a, button').forEach(el => {
            el.addEventListener('mouseenter', () => {
                ring.style.width = '50px';
                ring.style.height = '50px';
                ring.style.borderColor = 'var(--racing-red)';
            });
            el.addEventListener('mouseleave', () => {
                ring.style.width = '36px';
                ring.style.height = '36px';
                ring.style.borderColor = 'var(--neon-blue)';
            });
        });

        // ===== CLICK PARTICLE EFFECT =====
        document.addEventListener('click', function(e) {
            const colors = ['#e63946', '#00d4ff', '#ff6b35', '#ffd60a'];
            for (let i = 0; i < 6; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                const angle = (Math.PI * 2 * i) / 6;
                const dist = 20 + Math.random() * 30;
                p.style.cssText = `
                    left: ${e.clientX}px;
                    top: ${e.clientY}px;
                    background: ${colors[Math.floor(Math.random() * colors.length)]};
                    width: ${2 + Math.random() * 4}px;
                    height: ${2 + Math.random() * 4}px;
                    transform: translate(${Math.cos(angle) * dist}px, ${Math.sin(angle) * dist}px);
                    box-shadow: 0 0 6px currentColor;
                `;
                document.body.appendChild(p);
                setTimeout(() => p.remove(), 1000);
            }
        });

        // ===== COUNTER ANIMATION =====
        function animateCounter(el) {
            const target = parseInt(el.getAttribute('data-count'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = Math.floor(current) + (el.getAttribute('data-count') == '99' ? '%' : '+');
            }, 16);
        }

        // Trigger counters when hero is visible
        const heroObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    document.querySelectorAll('[data-count]').forEach(animateCounter);
                    heroObserver.disconnect();
                }
            });
        });
        const heroSection = document.getElementById('hero');
        if (heroSection) heroObserver.observe(heroSection);

        // ===== HEADER SCROLL EFFECT =====
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.style.background = 'rgba(5, 5, 10, 0.98)';
                header.style.boxShadow = '0 4px 40px rgba(0,0,0,0.9), 0 1px 0 rgba(0,212,255,0.2)';
            } else {
                header.style.background = 'rgba(10, 10, 15, 0.92)';
                header.style.boxShadow = '0 2px 40px rgba(0,0,0,0.8)';
            }
        });

        // ===== FILTER ACTIVE STATE =====
        document.querySelectorAll('#portfolio-flters li').forEach(li => {
            li.addEventListener('click', function() {
                document.querySelectorAll('#portfolio-flters li').forEach(l => l.classList.remove('filter-active'));
                this.classList.add('filter-active');
            });
        });
    </script>
</body>
</html>
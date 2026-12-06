<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="DN-Group of Innovators – ICT solutions for modern business." />
    <title>DN-Group · Innovators</title>
    <!-- favicon (browser logo) - now pointing directly to logo.png -->
    <link rel="icon" type="image/png" href="logo.png" />
    <link rel="apple-touch-icon" href="logo.png" />
    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <style>
        /* ----- reset & base (light only) ----- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: "Inter", sans-serif;
            background: #ffffff;
            color: #17284b;
            line-height: 1.6;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
        img {
            max-width: 100%;
            display: block;
        }

        /* ----- light palette (blue & green accents) ----- */
        :root {
            --navy: #1a2b4c;
            --blue-soft: #3b9bc7;
            --green-soft: #3f9e7c;
            --light-bg: #f7f9fc;
            --card-bg: #ffffff;
            --border-light: #e6ecf3;
            --text-dark: #17284b;
            --text-muted: #5b6f8c;
            --shadow: 0 8px 28px rgba(18, 34, 58, 0.06);
        }

        /* ----- navigation (light) ----- */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 999;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-light);
        }
        .nav-container {
            max-width: 1250px;
            margin: 0 auto;
            min-height: 78px;
            padding: 0 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo img {
            width: 54px;
            height: 54px;
            object-fit: contain;
        }
        .logo-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: var(--navy);
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }
        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            color: #2e405e;
            transition: 0.2s;
        }
        .nav-links a:hover {
            color: var(--blue-soft);
        }
        /* Time in nav – styled like a nav link */
        .nav-time {
            font-size: 14px;
            font-weight: 600;
            color: #2e405e;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: 4px;
        }
        .nav-time i {
            color: var(--blue-soft);
            font-size: 13px;
        }
        .nav-time #currentTime {
            font-weight: 600;
            color: var(--blue-soft);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .menu-button {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid var(--border-light);
            background: white;
            color: var(--text-dark);
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* ----- hero (light gradient) ----- */
        .hero {
            position: relative;
            min-height: 620px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: linear-gradient(115deg, #eaf3fa 0%, #dcebf5 100%);
        }
        .hero::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 155, 199, 0.13), transparent 70%);
            right: -120px;
            top: -140px;
        }
        .hero::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(63, 158, 124, 0.10), transparent 70%);
            left: -150px;
            bottom: -150px;
        }
        .hero-container {
            max-width: 1250px;
            width: 100%;
            margin: 0 auto;
            padding: 80px 25px;
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            align-items: center;
            gap: 50px;
        }
        .hero-content {
            max-width: 700px;
        }
        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--blue-soft);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 18px;
        }
        .hero h1 {
            font-size: clamp(38px, 5vw, 64px);
            line-height: 1.05;
            letter-spacing: -2px;
            color: var(--navy);
            margin-bottom: 22px;
        }
        .hero-description {
            max-width: 640px;
            color: #2e4468;
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 30px;
        }
        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 26px;
            border-radius: 40px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.25s;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: var(--blue-soft);
            color: white;
            box-shadow: 0 6px 18px rgba(59, 155, 199, 0.25);
        }
        .btn-primary:hover {
            background: #318bb3;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(59, 155, 199, 0.30);
        }
        .btn-outline {
            border: 1px solid #b6c9dd;
            color: var(--navy);
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(4px);
        }
        .btn-outline:hover {
            border-color: var(--blue-soft);
            color: var(--blue-soft);
            background: white;
        }

        /* ----- Hero Logo Card – circular MD photo ----- */
        .hero-logo-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .hero-logo-box {
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(6px);
            padding: 8px;
            box-shadow: 0 20px 60px rgba(26, 43, 76, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid rgba(255, 255, 255, 0.8);
            overflow: hidden;
            transition: 0.3s;
        }
        .hero-logo-box:hover {
            transform: scale(1.02);
            box-shadow: 0 28px 72px rgba(26, 43, 76, 0.20);
        }
        .hero-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        .hero-logo-caption {
            margin-top: 16px;
            text-align: center;
            color: var(--navy);
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.3px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(4px);
            padding: 8px 22px;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .hero-logo-caption span {
            color: var(--blue-soft);
            font-weight: 800;
        }

        /* ----- sections (light) ----- */
        .section {
            padding: 90px 25px;
        }
        .section-muted {
            background: var(--light-bg);
        }
        .section-container {
            max-width: 1250px;
            margin: 0 auto;
        }
        .section-heading {
            max-width: 740px;
            margin-bottom: 50px;
        }
        .section-heading.center {
            text-align: center;
            margin-left: auto;
            margin-right: auto;
        }
        .section-label {
            color: var(--blue-soft);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            margin-bottom: 12px;
        }
        .section-heading h2 {
            font-size: clamp(30px, 3.6vw, 44px);
            line-height: 1.15;
            letter-spacing: -1.2px;
            color: var(--navy);
            margin-bottom: 16px;
        }
        .section-description {
            color: var(--text-muted);
            font-size: 15px;
        }

        /* ----- about ----- */
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
        }
        .about-title {
            font-size: 38px;
            line-height: 1.15;
            color: var(--navy);
            margin-bottom: 20px;
        }
        .about-text {
            color: var(--text-muted);
            font-size: 16px;
            margin-bottom: 18px;
        }
        .about-highlight {
            margin-top: 28px;
            padding: 22px 26px;
            border-left: 4px solid var(--green-soft);
            background: #eef6f2;
            color: var(--navy);
            font-weight: 600;
            border-radius: 0 12px 12px 0;
        }
        .about-highlight i {
            color: var(--green-soft);
            margin-right: 6px;
        }
        .about-visual {
            min-height: 380px;
            border-radius: 30px;
            background: linear-gradient(135deg, #d7e5f0, #c4d9e8);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .about-visual::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(59, 155, 199, 0.15);
            top: -80px;
            right: -80px;
        }
        .about-visual::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(63, 158, 124, 0.10);
            bottom: -80px;
            left: -60px;
        }
        .about-visual-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: var(--navy);
        }
        .about-visual img {
            width: 140px;
            height: 140px;
            object-fit: contain;
            background: white;
            padding: 18px;
            border-radius: 24px;
            margin: 0 auto 20px;
            box-shadow: 0 12px 32px rgba(0,0,0,0.04);
        }
        .about-visual h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--navy);
        }
        .about-visual p {
            color: #2e4a6b;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* ----- why cards ----- */
        .why-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .why-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            padding: 32px 28px;
            transition: 0.3s;
            box-shadow: var(--shadow);
        }
        .why-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 48px rgba(18, 34, 58, 0.07);
        }
        .why-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            background: #e4eef9;
            color: var(--blue-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 20px;
        }
        .why-card h3 {
            font-size: 19px;
            color: var(--navy);
            margin-bottom: 10px;
        }
        .why-card p {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        /* ----- services ----- */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
        }
        .service-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            padding: 34px 30px;
            position: relative;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: var(--shadow);
        }
        .service-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-soft), var(--green-soft));
        }
        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 56px rgba(18, 34, 58, 0.07);
        }
        .service-number {
            font-size: 13px;
            font-weight: 800;
            color: var(--blue-soft);
            letter-spacing: 0.3px;
            margin-bottom: 18px;
        }
        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: #e2eefa;
            color: var(--blue-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 22px;
        }
        .service-card h3 {
            font-size: 20px;
            color: var(--navy);
            margin-bottom: 12px;
        }
        .service-card p {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 18px;
        }
        .service-list {
            list-style: none;
        }
        .service-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 13px;
            color: var(--text-muted);
        }
        .service-list i {
            color: var(--green-soft);
            margin-top: 4px;
            font-size: 14px;
        }

        /* ----- cta ----- */
        .cta {
            max-width: 1250px;
            margin: 0 auto 90px;
            padding: 70px 40px;
            border-radius: 40px;
            text-align: center;
            color: var(--navy);
            background: linear-gradient(120deg, #ddecf5, #cfe3ee);
            position: relative;
            overflow: hidden;
        }
        .cta::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(59, 155, 199, 0.08);
            right: -100px;
            bottom: -120px;
        }
        .cta-content {
            position: relative;
            z-index: 2;
        }
        .cta h2 {
            font-size: clamp(28px, 3.8vw, 42px);
            color: var(--navy);
            margin-bottom: 14px;
        }
        .cta p {
            max-width: 680px;
            margin: 0 auto 28px;
            color: #2a4468;
            font-size: 16px;
        }
        .cta .btn-primary {
            background: var(--green-soft);
            box-shadow: 0 6px 20px rgba(63, 158, 124, 0.25);
        }
        .cta .btn-primary:hover {
            background: #328b6b;
            box-shadow: 0 10px 28px rgba(63, 158, 124, 0.30);
        }

        /* ----- footer (light) ----- */
        .footer {
            background: #f2f6fc;
            color: var(--navy);
            padding: 30px 25px;
            border-top: 1px solid #dce6f0;
        }
        .footer-container {
            max-width: 1250px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .footer-brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }
        .footer-brand strong {
            font-size: 15px;
            font-weight: 700;
        }
        .footer-right {
            color: #3b5678;
            font-size: 13px;
            text-align: right;
        }
        .footer-right a {
            color: var(--blue-soft);
            font-weight: 600;
        }
        .footer-right a:hover {
            color: var(--green-soft);
        }

        /* ----- responsive ----- */
        @media (max-width: 950px) {
            .nav-links {
                position: absolute;
                top: 78px;
                left: 0;
                right: 0;
                background: white;
                border-bottom: 1px solid var(--border-light);
                padding: 24px 28px;
                display: none;
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                box-shadow: 0 12px 32px rgba(0,0,0,0.02);
            }
            .nav-links.active {
                display: flex;
            }
            .nav-time {
                margin-left: 0;
            }
            .menu-button {
                display: flex;
            }
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                padding-top: 60px;
            }
            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }
            .hero-buttons {
                justify-content: center;
            }
            .hero-logo-box {
                width: 220px;
                height: 220px;
                padding: 6px;
                margin: 0 auto;
            }
            .hero-logo-caption {
                font-size: 14px;
                padding: 6px 18px;
            }
            .about-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .why-grid,
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 600px) {
            .nav-container {
                padding: 0 16px;
                min-height: 68px;
            }
            .logo-name {
                display: none;
            }
            .hero-container {
                padding: 50px 18px 60px;
            }
            .hero h1 {
                font-size: 34px;
            }
            .hero-logo-box {
                width: 180px;
                height: 180px;
                padding: 4px;
            }
            .hero-logo-caption {
                font-size: 13px;
                padding: 5px 14px;
                margin-top: 12px;
            }
            .section {
                padding: 60px 18px;
            }
            .about-title {
                font-size: 30px;
            }
            .why-grid,
            .services-grid {
                grid-template-columns: 1fr;
            }
            .footer-container {
                flex-direction: column;
                text-align: center;
            }
            .footer-right {
                text-align: center;
            }
        }

        /* ===== PROFESSIONAL POLISH – LOGO & HEADER ENHANCEMENTS ===== */
        .navbar {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(230, 236, 243, 0.8);
            box-shadow: 0 2px 20px rgba(18, 34, 58, 0.02);
        }
        .logo img {
            width: 52px;
            height: 52px;
            filter: drop-shadow(0 2px 8px rgba(59, 155, 199, 0.12));
            transition: transform 0.25s ease;
        }
        .logo:hover img {
            transform: scale(1.02);
        }
        .logo-name {
            background: linear-gradient(135deg, var(--navy) 0%, #2a4a7a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            letter-spacing: -0.3px;
        }
        .hero-logo-box {
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 24px 64px rgba(26, 43, 76, 0.18), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
            border: 4px solid white;
        }
        .hero-logo-box img {
            object-fit: cover;
            border-radius: 50%;
        }
        .service-card::before {
            background: linear-gradient(90deg, var(--blue-soft) 0%, var(--green-soft) 100%);
            height: 4px;
        }
        .footer-brand img {
            filter: grayscale(0.2);
            opacity: 0.9;
        }
        .btn {
            letter-spacing: 0.2px;
        }
        .nav-links a {
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--blue-soft);
            transition: width 0.25s ease;
        }
        .nav-links a:hover::after {
            width: 100%;
        }
    </style>
</head>
<body>

<!-- ===== NAVIGATION ===== -->
<header class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">
            <!-- Logo path updated to just logo.png -->
            <img src="logo.png" alt="DN-Group" />
            <span class="logo-name">DN-GROUP</span>
        </a>
        <nav>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <!-- Time displayed inline with nav -->
                <li class="nav-time">
                    <i class="fa-regular fa-clock"></i>
                    <span id="currentTime">--</span>
                </li>
            </ul>
        </nav>
        <div class="nav-actions">
            <button class="menu-button" onclick="toggleMenu()" aria-label="Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-label"><i class="fa-solid fa-microchip"></i> ICT INNOVATORS</div>
            <h1>Providing Solutions to Help Business Grow</h1>
            <p class="hero-description">
                We believe we can provide advanced solutions that help businesses and individuals succeed in today's ever-changing world. Our solutions are designed to make life easier, more efficient, and more productive.
            </p>
            <div class="hero-buttons">
                <a href="services.php" class="btn btn-primary">Explore Our Services <i class="fa-solid fa-arrow-right"></i></a>
                <a href="contact.php" class="btn btn-outline">Contact Us <i class="fa-regular fa-envelope"></i></a>
            </div>
        </div>
        <div class="hero-logo-card">
            <div class="hero-logo-box">
                <!-- Updated david.png path -->
                <img src="david.png" alt="Managing Director - DN Group" />
            </div>
            <div class="hero-logo-caption">
                <i class="fa-regular fa-user" style="color: var(--blue-soft); margin-right: 6px;"></i>
                Managing Director <span>·</span> DN Group
            </div>
        </div>
    </div>
</section>

<!-- ===== WHO WE ARE ===== -->
<section class="section">
    <div class="section-container">
        <div class="about-grid">
            <div>
                <div class="section-label">Who We Are</div>
                <h2 class="about-title">Your Technology Partner for Digital Solutions</h2>
                <p class="about-text">DN-Group of Innovators is a forward-thinking ICT solutions provider offering innovative, reliable, and cost-effective technology services.</p>
                <p class="about-text">We specialize in software development, website design, web application development, network administration and maintenance. We combine technical expertise, creativity and practical solutions to address the real challenges faced by businesses and individuals.</p>
                <p class="about-text">Our mission is to help businesses and individuals achieve growth and digital transformation through tailored, high-quality technology solutions.</p>
                <div class="about-highlight">
                    <i class="fa-solid fa-quote-left"></i> Technology should make work easier, businesses more efficient, and opportunities more accessible.
                </div>
            </div>
            <div class="about-visual">
                <div class="about-visual-content">
                    <!-- Updated logo path -->
                    <img src="logo.png" alt="DN-Group" />
                    <h3>DN-Group of Innovators</h3>
                    <p>ICT INNOVATORS</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHY CHOOSE US ===== -->
<section class="section section-muted">
    <div class="section-container">
        <div class="section-heading center">
            <div class="section-label">Why Choose Us</div>
            <h2>Technology Built Around Your Needs</h2>
            <p class="section-description">We focus on delivering technology solutions that are practical, dependable and designed to create real value.</p>
        </div>
        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon"><i class="fa-solid fa-lightbulb"></i></div>
                <h3>Expertise & Innovation</h3>
                <p>We stay ahead with modern technologies, creative thinking and best practices to deliver effective digital solutions.</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fa-solid fa-sliders"></i></div>
                <h3>Customized Solutions</h3>
                <p>Every business is different. We design and develop solutions around your specific needs, challenges and objectives.</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Reliability & Trust</h3>
                <p>We value dependable service, quality delivery, clear communication and long-term relationships with our clients.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="section">
    <div class="section-container">
        <div class="section-heading center">
            <div class="section-label">Our Services</div>
            <h2>Professional ICT Solutions for Modern Businesses</h2>
            <p class="section-description">From building modern websites and powerful web applications to maintaining reliable networks, we provide technology solutions that help our clients work smarter and grow.</p>
        </div>
        <div class="services-grid">
            <!-- 1 -->
            <article class="service-card">
                <div class="service-number">01 / SOFTWARE DEVELOPMENT</div>
                <div class="service-icon"><i class="fa-solid fa-code"></i></div>
                <h3>Website Designing</h3>
                <p>We design modern, responsive and professional websites that give businesses a strong digital presence and make it easy for customers to discover, understand and connect with them.</p>
                <ul class="service-list">
                    <li><i class="fa-solid fa-check"></i> Modern and professional design</li>
                    <li><i class="fa-solid fa-check"></i> Mobile-friendly and responsive</li>
                    <li><i class="fa-solid fa-check"></i> Fast and user-friendly interfaces</li>
                    <li><i class="fa-solid fa-check"></i> Professional business presentation</li>
                </ul>
            </article>
            <!-- 2 -->
            <article class="service-card">
                <div class="service-number">02 / SOFTWARE DEVELOPMENT</div>
                <div class="service-icon"><i class="fa-solid fa-laptop-code"></i></div>
                <h3>Web Application Development</h3>
                <p>We develop customized web applications that help organizations automate processes, manage information, improve productivity and provide better services to their users.</p>
                <ul class="service-list">
                    <li><i class="fa-solid fa-check"></i> Customized business applications</li>
                    <li><i class="fa-solid fa-check"></i> Database-driven systems</li>
                    <li><i class="fa-solid fa-check"></i> Business process automation</li>
                    <li><i class="fa-solid fa-check"></i> Secure and scalable solutions</li>
                </ul>
            </article>
            <!-- 3 -->
            <article class="service-card">
                <div class="service-number">03 / NETWORK SERVICES</div>
                <div class="service-icon"><i class="fa-solid fa-network-wired"></i></div>
                <h3>Network Administration & Maintenance</h3>
                <p>We provide reliable network administration and maintenance services to help organizations maintain secure, stable and efficient IT network infrastructure.</p>
                <ul class="service-list">
                    <li><i class="fa-solid fa-check"></i> Network configuration and administration</li>
                    <li><i class="fa-solid fa-check"></i> Network monitoring and maintenance</li>
                    <li><i class="fa-solid fa-check"></i> Troubleshooting and technical support</li>
                    <li><i class="fa-solid fa-check"></i> Reliable and secure connectivity</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="cta">
    <div class="cta-content">
        <h2>Ready to Transform Your Business with Technology?</h2>
        <p>Whether you need a professional website, a customized web application or reliable network support, DN-Group is ready to help you turn your ideas into practical technology solutions.</p>
        <a href="contact.php" class="btn btn-primary">Talk to Us <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <!-- Updated logo path -->
            <img src="logo.png" alt="DN-Group" />
            <strong>DN-Group of Innovators</strong>
        </div>
        <div class="footer-right">
            <a href="mailto:info.dngroup1@gmail.com">info.dngroup1@gmail.com</a> &nbsp; • &nbsp; 
            Powered by DN-Group &nbsp; • &nbsp; All rights reserved
        </div>
    </div>
</footer>

<script>
    // mobile menu toggle
    function toggleMenu() {
        document.getElementById('navLinks').classList.toggle('active');
    }

    // close menu on link click
    document.querySelectorAll('#navLinks a').forEach(link => {
        link.addEventListener('click', () => {
            document.getElementById('navLinks').classList.remove('active');
        });
    });

    // current time – displayed in nav bar
    function updateTime() {
        const now = new Date();
        const time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        document.getElementById('currentTime').textContent = time;
    }
    updateTime();
    setInterval(updateTime, 1000);
</script>

</body>
</html>
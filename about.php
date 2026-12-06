<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="DN-Group of Innovators – About us, mission, values and ICT solutions." />
    <title>About · DN-Group</title>
    <!-- favicon - now pointing directly to logo.png -->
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
        .nav-links a.active {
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

        /* ----- about hero (light gradient) ----- */
        .about-hero {
            position: relative;
            padding: 70px 25px 50px;
            background: linear-gradient(115deg, #eaf3fa 0%, #dcebf5 100%);
            overflow: hidden;
            text-align: center;
        }
        .about-hero::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 155, 199, 0.10), transparent 70%);
            right: -80px;
            top: -100px;
        }
        .about-hero::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(63, 158, 124, 0.08), transparent 70%);
            left: -80px;
            bottom: -100px;
        }
        .about-hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .about-hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--blue-soft);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 16px;
        }
        .about-hero h1 {
            font-size: clamp(36px, 4.5vw, 56px);
            line-height: 1.1;
            letter-spacing: -1.5px;
            color: var(--navy);
            margin-bottom: 16px;
        }
        .about-hero p {
            max-width: 600px;
            margin: 0 auto;
            color: #2e4468;
            font-size: 17px;
            line-height: 1.7;
        }

        /* ----- about content ----- */
        .about-section {
            padding: 60px 25px 80px;
        }
        .about-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Mission & Vision row */
        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 50px;
        }
        .mission-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            padding: 32px 30px;
            box-shadow: var(--shadow);
            transition: 0.3s;
        }
        .mission-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(18, 34, 58, 0.08);
        }
        .mission-card .icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: #e4eef9;
            color: var(--blue-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }
        .mission-card h3 {
            font-size: 20px;
            color: var(--navy);
            margin-bottom: 10px;
        }
        .mission-card p {
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.7;
        }

        /* Who We Are – full width */
        .who-we-are {
            background: var(--light-bg);
            border-radius: 24px;
            padding: 40px 45px;
            margin-bottom: 50px;
            border: 1px solid var(--border-light);
        }
        .who-we-are h2 {
            font-size: 28px;
            color: var(--navy);
            margin-bottom: 14px;
        }
        .who-we-are p {
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 12px;
        }
        .who-we-are .highlight {
            color: var(--blue-soft);
            font-weight: 600;
        }

        /* Why Choose Us – 3 cards */
        .why-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 50px;
        }
        .why-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            padding: 30px 28px;
            transition: 0.3s;
            box-shadow: var(--shadow);
        }
        .why-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(18, 34, 58, 0.08);
        }
        .why-card .icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: #e4eef9;
            color: var(--blue-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }
        .why-card h3 {
            font-size: 18px;
            color: var(--navy);
            margin-bottom: 8px;
        }
        .why-card p {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        /* Services overview – 3 columns */
        .services-overview {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 10px;
        }
        .service-overview-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            padding: 28px 26px;
            text-align: center;
            transition: 0.3s;
            box-shadow: var(--shadow);
        }
        .service-overview-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(18, 34, 58, 0.08);
        }
        .service-overview-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: #e4eef9;
            color: var(--blue-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 14px;
        }
        .service-overview-card h4 {
            font-size: 17px;
            color: var(--navy);
            margin-bottom: 6px;
        }
        .service-overview-card p {
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.6;
        }
        .service-overview-card .sub-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--green-soft);
            background: #eef6f2;
            padding: 2px 14px;
            border-radius: 12px;
            margin-top: 8px;
        }

        /* CTA Banner */
        .cta-banner {
            max-width: 1100px;
            margin: 50px auto 0;
            padding: 50px 40px;
            border-radius: 30px;
            text-align: center;
            color: var(--navy);
            background: linear-gradient(120deg, #ddecf5, #cfe3ee);
            position: relative;
            overflow: hidden;
        }
        .cta-banner::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(59, 155, 199, 0.08);
            right: -80px;
            bottom: -100px;
        }
        .cta-banner-content {
            position: relative;
            z-index: 2;
        }
        .cta-banner h2 {
            font-size: clamp(26px, 3.5vw, 38px);
            margin-bottom: 12px;
        }
        .cta-banner p {
            max-width: 620px;
            margin: 0 auto 22px;
            color: #2a4468;
            font-size: 15px;
        }
        .cta-banner .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 32px;
            border-radius: 40px;
            background: var(--green-soft);
            color: white;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }
        .cta-banner .btn-primary:hover {
            background: #328b6b;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(63, 158, 124, 0.30);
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
            .mission-vision {
                grid-template-columns: 1fr;
            }
            .why-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .services-overview {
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
            .about-hero {
                padding: 50px 18px 30px;
            }
            .about-hero h1 {
                font-size: 30px;
            }
            .about-section {
                padding: 40px 18px 60px;
            }
            .who-we-are {
                padding: 28px 20px;
            }
            .who-we-are h2 {
                font-size: 24px;
            }
            .why-grid {
                grid-template-columns: 1fr;
            }
            .services-overview {
                grid-template-columns: 1fr;
            }
            .cta-banner {
                padding: 36px 24px;
                margin: 30px 0 0;
                border-radius: 20px;
            }
            .cta-banner h2 {
                font-size: 24px;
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
        .footer-brand img {
            filter: grayscale(0.2);
            opacity: 0.9;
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
        .nav-links a:hover::after,
        .nav-links a.active::after {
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
                <li><a href="about.php" class="active">About</a></li>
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

<!-- ===== ABOUT HERO ===== -->
<section class="about-hero">
    <div class="about-hero-content">
        <div class="about-hero-label"><i class="fa-regular fa-building"></i> About Us</div>
        <h1>Your Technology Partner for Digital Solutions</h1>
        <p>DN-Group of Innovators is a forward-thinking tech solutions provider offering innovative, reliable, and cost-effective services to help businesses and individuals achieve growth and digital transformation.</p>
    </div>
</section>

<!-- ===== ABOUT CONTENT ===== -->
<section class="about-section">
    <div class="about-container">

        <!-- Mission & Vision -->
        <div class="mission-vision">
            <div class="mission-card">
                <div class="icon"><i class="fa-regular fa-flag"></i></div>
                <h3>Our Mission</h3>
                <p>To help businesses and individuals achieve growth and digital transformation through tailored, high-quality technology solutions driven by expertise and creativity.</p>
            </div>
            <div class="mission-card">
                <div class="icon"><i class="fa-regular fa-eye"></i></div>
                <h3>Our Vision</h3>
                <p>To be a leading ICT solutions provider in Africa, empowering organizations with innovative technology that drives efficiency, growth, and sustainable development.</p>
            </div>
        </div>

        <!-- Who We Are -->
        <div class="who-we-are">
            <h2>Who We Are</h2>
            <p><strong>DN-Group of Innovators</strong> is a forward-thinking tech solutions provider offering innovative, reliable, and cost-effective services.</p>
            <p>We specialize in <span class="highlight">software development, IT support, networking, AI solutions, and digital transformation</span>. Our team combines technical expertise, creativity, and practical solutions to address the real challenges faced by businesses and individuals.</p>
            <p>We believe technology should make work easier, businesses more efficient, and opportunities more accessible. That's why we design and deliver solutions that are tailored, scalable, and built to last.</p>
        </div>

        <!-- Why Choose Us -->
        <h2 style="font-size: 28px; color: var(--navy); margin-bottom: 20px; text-align: center;">Why Choose Us</h2>
        <div class="why-grid">
            <div class="why-card">
                <div class="icon"><i class="fa-solid fa-lightbulb"></i></div>
                <h3>Expertise &amp; Innovation</h3>
                <p>We stay ahead with the latest technologies and best practices to deliver effective digital solutions.</p>
            </div>
            <div class="why-card">
                <div class="icon"><i class="fa-solid fa-sliders"></i></div>
                <h3>Customized Solutions</h3>
                <p>Tailored services designed to meet your unique business challenges and objectives.</p>
            </div>
            <div class="why-card">
                <div class="icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Reliability &amp; Trust</h3>
                <p>On-time delivery with consistent quality, clear communication and long-term relationships.</p>
            </div>
        </div>

        <!-- Our Services Overview -->
        <h2 style="font-size: 28px; color: var(--navy); margin-bottom: 20px; text-align: center;">What We Do</h2>
        <div class="services-overview">
            <div class="service-overview-card">
                <div class="icon"><i class="fa-solid fa-code"></i></div>
                <h4>Information Technology</h4>
                <p>Websites and web applications, hosting services, network administration and maintenance.</p>
                <span class="sub-tag">IT Solutions</span>
            </div>
            <div class="service-overview-card">
                <div class="icon"><i class="fa-solid fa-diagram-project"></i></div>
                <h4>Project Management</h4>
                <p>Strategic planning &amp; execution, project design, resource allocation, risk management.</p>
                <span class="sub-tag">Management</span>
            </div>
            <div class="service-overview-card">
                <div class="icon"><i class="fa-solid fa-chart-line"></i></div>
                <h4>Digital Marketing</h4>
                <p>Online advertising &amp; analytics, boosting your business, market analysis.</p>
                <span class="sub-tag">Marketing</span>
            </div>
        </div>

        <!-- CTA Banner -->
        <div class="cta-banner">
            <div class="cta-banner-content">
                <h2>Ready to Grow Your Business with Technology?</h2>
                <p>Whether you need IT solutions, project management or digital marketing — DN-Group is ready to help you turn your ideas into practical, high-impact results.</p>
                <a href="contact.php" class="btn-primary">Talk to Us <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>

    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <!-- Logo path updated -->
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
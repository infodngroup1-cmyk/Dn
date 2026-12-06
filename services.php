<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="DN-Group ICT Services – Website Design, Web Applications, Network Administration & Maintenance." />
    <title>Services · DN-Group</title>
    <!-- favicon - pointing directly to logo.png -->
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

        /* ----- services hero (light gradient) ----- */
        .services-hero {
            position: relative;
            padding: 70px 25px 50px;
            background: linear-gradient(115deg, #eaf3fa 0%, #dcebf5 100%);
            overflow: hidden;
            text-align: center;
        }
        .services-hero::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 155, 199, 0.10), transparent 70%);
            right: -80px;
            top: -100px;
        }
        .services-hero::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(63, 158, 124, 0.08), transparent 70%);
            left: -80px;
            bottom: -100px;
        }
        .services-hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .services-hero-label {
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
        .services-hero h1 {
            font-size: clamp(36px, 4.5vw, 56px);
            line-height: 1.1;
            letter-spacing: -1.5px;
            color: var(--navy);
            margin-bottom: 16px;
        }
        .services-hero p {
            max-width: 600px;
            margin: 0 auto;
            color: #2e4468;
            font-size: 17px;
            line-height: 1.7;
        }

        /* ----- services detail section ----- */
        .services-section {
            padding: 60px 25px 80px;
        }
        .services-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .service-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            padding: 40px 0;
            border-bottom: 1px solid var(--border-light);
        }
        .service-detail:last-child {
            border-bottom: none;
        }
        .service-detail.reverse {
            direction: rtl;
        }
        .service-detail.reverse > * {
            direction: ltr;
        }

        .service-detail-content h2 {
            font-size: 28px;
            color: var(--navy);
            margin-bottom: 8px;
        }
        .service-detail-content .service-tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--blue-soft);
            background: #e4eef9;
            padding: 4px 16px;
            border-radius: 20px;
            margin-bottom: 14px;
        }
        .service-detail-content p {
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 16px;
        }
        .service-detail-content ul {
            list-style: none;
            padding: 0;
        }
        .service-detail-content ul li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }
        .service-detail-content ul li i {
            color: var(--green-soft);
            font-size: 16px;
            width: 20px;
        }
        .service-detail-content .btn-service {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 14px;
            padding: 12px 28px;
            border-radius: 40px;
            background: var(--blue-soft);
            color: white;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }
        .service-detail-content .btn-service:hover {
            background: #318bb3;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(59, 155, 199, 0.25);
        }

        .service-detail-image {
            background: linear-gradient(135deg, #d7e5f0, #c4d9e8);
            border-radius: 24px;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
            color: var(--blue-soft);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }
        .service-detail-image::before {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(59, 155, 199, 0.10);
            top: -60px;
            right: -60px;
        }
        .service-detail-image::after {
            content: "";
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(63, 158, 124, 0.08);
            bottom: -50px;
            left: -50px;
        }
        .service-detail-image i {
            position: relative;
            z-index: 2;
        }

        /* ----- CTA Banner (consistent with index) ----- */
        .cta-banner {
            max-width: 1100px;
            margin: 40px auto 0;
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
            .service-detail {
                grid-template-columns: 1fr;
                gap: 30px;
                text-align: center;
            }
            .service-detail.reverse {
                direction: ltr;
            }
            .service-detail-content ul li {
                justify-content: center;
            }
            .service-detail-content .btn-service {
                margin: 14px auto 0;
            }
            .service-detail-image {
                min-height: 180px;
                font-size: 48px;
                padding: 30px;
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
            .services-hero {
                padding: 50px 18px 30px;
            }
            .services-hero h1 {
                font-size: 30px;
            }
            .services-section {
                padding: 40px 18px 60px;
            }
            .service-detail {
                padding: 30px 0;
            }
            .service-detail-content h2 {
                font-size: 24px;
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
                <li><a href="about.php">About</a></li>
                <li><a href="services.php" class="active">Services</a></li>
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

<!-- ===== SERVICES HERO ===== -->
<section class="services-hero">
    <div class="services-hero-content">
        <div class="services-hero-label"><i class="fa-solid fa-microchip"></i> What We Offer</div>
        <h1>Professional ICT Services for Modern Business</h1>
        <p>From building modern websites and powerful web applications to maintaining reliable networks — we deliver technology solutions that help you work smarter and grow.</p>
    </div>
</section>

<!-- ===== SERVICES DETAIL ===== -->
<section class="services-section">
    <div class="services-container">

        <!-- Service 1: Website Designing -->
        <div class="service-detail">
            <div class="service-detail-content">
                <span class="service-tag"><i class="fa-solid fa-code"></i> Software Development</span>
                <h2>Website Designing</h2>
                <p>We design modern, responsive and professional websites that give businesses a strong digital presence. Our websites make it easy for customers to discover, understand and connect with your brand.</p>
                <ul>
                    <li><i class="fa-solid fa-check"></i> Modern and professional design</li>
                    <li><i class="fa-solid fa-check"></i> Mobile-friendly and responsive</li>
                    <li><i class="fa-solid fa-check"></i> Fast and user-friendly interfaces</li>
                    <li><i class="fa-solid fa-check"></i> Professional business presentation</li>
                </ul>
                <a href="contact.php" class="btn-service">Get a Quote <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="service-detail-image">
                <i class="fa-solid fa-code"></i>
            </div>
        </div>

        <!-- Service 2: Web Application Development -->
        <div class="service-detail reverse">
            <div class="service-detail-content">
                <span class="service-tag"><i class="fa-solid fa-laptop-code"></i> Software Development</span>
                <h2>Web Application Development</h2>
                <p>We develop customized web applications that help organizations automate processes, manage information, improve productivity and provide better services to their users. Scalable, secure and tailored to your needs.</p>
                <ul>
                    <li><i class="fa-solid fa-check"></i> Customized business applications</li>
                    <li><i class="fa-solid fa-check"></i> Database-driven systems</li>
                    <li><i class="fa-solid fa-check"></i> Business process automation</li>
                    <li><i class="fa-solid fa-check"></i> Secure and scalable solutions</li>
                </ul>
                <a href="contact.php" class="btn-service">Get a Quote <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="service-detail-image">
                <i class="fa-solid fa-laptop-code"></i>
            </div>
        </div>

        <!-- Service 3: Network Administration & Maintenance -->
        <div class="service-detail">
            <div class="service-detail-content">
                <span class="service-tag"><i class="fa-solid fa-network-wired"></i> Network Services</span>
                <h2>Network Administration &amp; Maintenance</h2>
                <p>We provide reliable network administration and maintenance services to help organizations maintain secure, stable and efficient IT network infrastructure. Keep your business connected and protected.</p>
                <ul>
                    <li><i class="fa-solid fa-check"></i> Network configuration and administration</li>
                    <li><i class="fa-solid fa-check"></i> Network monitoring and maintenance</li>
                    <li><i class="fa-solid fa-check"></i> Troubleshooting and technical support</li>
                    <li><i class="fa-solid fa-check"></i> Reliable and secure connectivity</li>
                </ul>
                <a href="contact.php" class="btn-service">Get a Quote <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="service-detail-image">
                <i class="fa-solid fa-network-wired"></i>
            </div>
        </div>

        <!-- CTA Banner -->
        <div class="cta-banner">
            <div class="cta-banner-content">
                <h2>Ready to Transform Your Business with Technology?</h2>
                <p>Whether you need a professional website, a customized web application or reliable network support — DN-Group is ready to help you turn your ideas into practical technology solutions.</p>
                <a href="contact.php" class="btn-primary">Talk to Us <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>

    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand">
            <!-- Logo path updated to just logo.png -->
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
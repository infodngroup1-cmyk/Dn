<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Contact DN-Group of Innovators – ICT solutions for modern business." />
    <title>Contact · DN-Group</title>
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

        /* ----- contact hero (light gradient) ----- */
        .contact-hero {
            position: relative;
            padding: 70px 25px 50px;
            background: linear-gradient(115deg, #eaf3fa 0%, #dcebf5 100%);
            overflow: hidden;
            text-align: center;
        }
        .contact-hero::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 155, 199, 0.10), transparent 70%);
            right: -80px;
            top: -100px;
        }
        .contact-hero::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(63, 158, 124, 0.08), transparent 70%);
            left: -80px;
            bottom: -100px;
        }
        .contact-hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .contact-hero-label {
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
        .contact-hero h1 {
            font-size: clamp(36px, 4.5vw, 56px);
            line-height: 1.1;
            letter-spacing: -1.5px;
            color: var(--navy);
            margin-bottom: 16px;
        }
        .contact-hero p {
            max-width: 600px;
            margin: 0 auto;
            color: #2e4468;
            font-size: 17px;
            line-height: 1.7;
        }

        /* ----- contact cards section ----- */
        .contact-section {
            padding: 60px 25px 80px;
        }
        .contact-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 50px;
        }

        .contact-card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            padding: 32px 30px;
            transition: 0.3s;
            box-shadow: var(--shadow);
            display: flex;
            align-items: flex-start;
            gap: 18px;
        }
        .contact-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(18, 34, 58, 0.08);
        }
        .contact-icon {
            width: 56px;
            height: 56px;
            min-width: 56px;
            border-radius: 14px;
            background: #e4eef9;
            color: var(--blue-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .contact-card-content h3 {
            font-size: 17px;
            color: var(--navy);
            margin-bottom: 4px;
        }
        .contact-card-content p {
            color: var(--text-muted);
            font-size: 14px;
            word-break: break-word;
        }
        .contact-card-content a {
            color: var(--blue-soft);
            font-weight: 600;
            transition: 0.2s;
        }
        .contact-card-content a:hover {
            color: var(--green-soft);
        }

        /* social media row */
        .social-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        .social-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            border-radius: 40px;
            border: 1px solid var(--border-light);
            background: white;
            color: var(--navy);
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
            box-shadow: var(--shadow);
        }
        .social-link i {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }
        .social-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(18, 34, 58, 0.10);
            border-color: var(--blue-soft);
        }
        .social-link.facebook:hover i { color: #1877f2; }
        .social-link.instagram:hover i { color: #e4405f; }
        .social-link.whatsapp:hover i { color: #25d366; }
        .social-link.email:hover i { color: var(--blue-soft); }
        .social-link.phone:hover i { color: var(--green-soft); }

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
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .social-row {
                gap: 14px;
            }
            .social-link {
                padding: 12px 20px;
                font-size: 13px;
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
            .contact-hero {
                padding: 50px 18px 30px;
            }
            .contact-hero h1 {
                font-size: 30px;
            }
            .contact-section {
                padding: 40px 18px 60px;
            }
            .contact-card {
                padding: 24px 20px;
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .contact-icon {
                width: 50px;
                height: 50px;
                min-width: 50px;
                font-size: 20px;
            }
            .social-row {
                flex-direction: column;
                align-items: center;
            }
            .social-link {
                width: 100%;
                max-width: 280px;
                justify-content: center;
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
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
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

<!-- ===== CONTACT HERO ===== -->
<section class="contact-hero">
    <div class="contact-hero-content">
        <div class="contact-hero-label"><i class="fa-regular fa-message"></i> Get in Touch</div>
        <h1>Let's Connect &amp; Innovate Together</h1>
        <p>Have a project in mind or need ICT solutions? Reach out to us — we're here to help you grow with technology.</p>
    </div>
</section>

<!-- ===== CONTACT CARDS ===== -->
<section class="contact-section">
    <div class="contact-container">

        <!-- contact grid: email, phone, WhatsApp, call -->
        <div class="contact-grid">
            <!-- Email -->
            <div class="contact-card">
                <div class="contact-icon"><i class="fa-regular fa-envelope"></i></div>
                <div class="contact-card-content">
                    <h3>Email</h3>
                    <p><a href="mailto:info.dngroup1@gmail.com">info.dngroup1@gmail.com</a></p>
                </div>
            </div>

            <!-- WhatsApp -->
            <div class="contact-card">
                <div class="contact-icon"><i class="fa-brands fa-whatsapp"></i></div>
                <div class="contact-card-content">
                    <h3>WhatsApp</h3>
                    <p><a href="https://wa.me/250783561459" target="_blank">+250 783 561 459</a></p>
                </div>
            </div>

            <!-- Call / Phone -->
            <div class="contact-card">
                <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
                <div class="contact-card-content">
                    <h3>Call Us</h3>
                    <p><a href="tel:+250798393592">+250 798 393 592</a></p>
                </div>
            </div>

            <!-- Location / Office (optional placeholder) -->
            <div class="contact-card">
                <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div class="contact-card-content">
                    <h3>Our Office</h3>
                    <p>Kigali, Rwanda</p>
                </div>
            </div>
        </div>

        <!-- Social media row -->
        <div class="social-row">
            <a href="https://web.facebook.com/profile.php?id=61592747278836" target="_blank" class="social-link facebook">
                <i class="fa-brands fa-facebook"></i> Facebook
            </a>
            <a href="https://www.instagram.com/dngroup.1" target="_blank" class="social-link instagram">
                <i class="fa-brands fa-instagram"></i> Instagram
            </a>
            <a href="https://wa.me/250783561459" target="_blank" class="social-link whatsapp">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp
            </a>
            <a href="mailto:info.dngroup1@gmail.com" class="social-link email">
                <i class="fa-regular fa-envelope"></i> Email
            </a>
            <a href="tel:+250798393592" class="social-link phone">
                <i class="fa-solid fa-phone"></i> Call
            </a>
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
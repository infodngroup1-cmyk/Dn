<?php

session_start();

/* =========================================================
   LANGUAGE
========================================================= */

if (isset($_GET['lang'])) {

    $allowed_languages = ['en', 'rw', 'fr'];

    if (in_array($_GET['lang'], $allowed_languages)) {
        $_SESSION['language'] = $_GET['lang'];

        setcookie(
            "language",
            $_GET['lang'],
            time() + (365 * 24 * 60 * 60),
            "/"
        );
    }
}

/* Use session first, then cookie, then English */
$language = $_SESSION['language']
    ?? $_COOKIE['language']
    ?? 'en';

/* Safety check */
if (!in_array($language, ['en', 'rw', 'fr'])) {
    $language = 'en';
}

/* Load language file */
$lang_file = __DIR__ . "/lang/" . $language . ".php";

if (file_exists($lang_file)) {
    $lang = include $lang_file;
} else {
    $lang = include __DIR__ . "/lang/en.php";
}


/* =========================================================
   HELPER FUNCTION
========================================================= */

function t($key, $default = '')
{
    global $lang;

    return $lang[$key] ?? $default;
}

?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($language); ?>">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="<?php echo htmlspecialchars(
            t(
                'company_description',
                'DN-Group is a modern company providing professional services and innovative solutions.'
            )
        ); ?>"
    >

    <meta
        name="theme-color"
        content="#0b1220"
    >

    <title>
        <?php echo htmlspecialchars(
            t('company_name', 'DN-Group')
        ); ?>
    </title>


    <!-- =====================================================
         WEBSITE FAVICON / BROWSER LOGO
    ====================================================== -->

    <link
        rel="icon"
        type="image/png"
        href="dngroup.png"
    >

    <link
        rel="apple-touch-icon"
        href="dngroup.png"
    >


    <!-- =====================================================
         GOOGLE FONT
    ====================================================== -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <!-- =====================================================
         ICONS
    ====================================================== -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <style>

        /* =====================================================
           RESET
        ====================================================== */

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
            background: #f7f9fc;
            color: #172033;
            line-height: 1.6;
            transition:
                background 0.3s ease,
                color 0.3s ease;
        }


        a {
            text-decoration: none;
            color: inherit;
        }


        img {
            max-width: 100%;
            display: block;
        }


        /* =====================================================
           DARK MODE
        ====================================================== */

        body.dark-mode {
            background: #0b1220;
            color: #f1f5f9;
        }


        body.dark-mode .navbar {
            background: rgba(11, 18, 32, 0.95);
            border-bottom-color: rgba(255,255,255,0.08);
        }


        body.dark-mode .nav-links a {
            color: #dbe4f0;
        }


        body.dark-mode .nav-links a:hover {
            color: #60a5fa;
        }


        body.dark-mode .about-card,
        body.dark-mode .service-card {
            background: #111a2b;
            border-color: rgba(255,255,255,0.08);
        }


        body.dark-mode .section-description {
            color: #aebbd0;
        }


        body.dark-mode .footer {
            background: #060b14;
        }


        /* =====================================================
           NAVBAR
        ====================================================== */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;

            width: 100%;

            background: rgba(255,255,255,0.95);

            backdrop-filter: blur(15px);

            border-bottom: 1px solid #e8edf4;

            transition: 0.3s ease;
        }


        .nav-container {
            max-width: 1200px;
            margin: auto;

            min-height: 76px;

            padding: 0 25px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }


        /* =====================================================
           LOGO
        ====================================================== */

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;

            font-size: 21px;
            font-weight: 800;
        }


        .logo img {
            width: 48px;
            height: 48px;

            object-fit: contain;

            border-radius: 10px;
        }


        .logo-text {
            font-weight: 800;
            letter-spacing: -0.5px;
        }


        /* =====================================================
           NAV LINKS
        ====================================================== */

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;

            list-style: none;
        }


        .nav-links a {
            color: #344054;

            font-size: 14px;
            font-weight: 600;

            transition: 0.25s ease;

            position: relative;
        }


        .nav-links a::after {
            content: "";

            position: absolute;

            left: 0;
            bottom: -7px;

            width: 0;
            height: 2px;

            background: #2563eb;

            transition: width 0.25s ease;
        }


        .nav-links a:hover {
            color: #2563eb;
        }


        .nav-links a:hover::after {
            width: 100%;
        }


        /* =====================================================
           NAV ACTIONS
        ====================================================== */

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }


        .language-select {
            border: 1px solid #dbe2ea;

            background: #ffffff;

            color: #172033;

            border-radius: 9px;

            padding: 9px 12px;

            font-size: 13px;

            cursor: pointer;

            outline: none;
        }


        body.dark-mode .language-select {
            background: #111a2b;
            color: #ffffff;
            border-color: #2a3950;
        }


        .theme-button {
            width: 40px;
            height: 40px;

            border: 1px solid #dbe2ea;

            background: #ffffff;

            color: #172033;

            border-radius: 9px;

            cursor: pointer;

            display: flex;
            align-items: center;
            justify-content: center;

            transition: 0.25s ease;
        }


        .theme-button:hover {
            transform: translateY(-2px);
        }


        body.dark-mode .theme-button {
            background: #111a2b;
            color: #ffffff;
            border-color: #2a3950;
        }


        /* =====================================================
           MOBILE MENU
        ====================================================== */

        .menu-button {
            display: none;

            width: 40px;
            height: 40px;

            border: 1px solid #dbe2ea;

            background: transparent;

            border-radius: 9px;

            cursor: pointer;

            font-size: 18px;
        }


        body.dark-mode .menu-button {
            color: white;
            border-color: #2a3950;
        }


        /* =====================================================
           HERO
        ====================================================== */

        .hero {
            min-height: 650px;

            display: flex;
            align-items: center;

            position: relative;

            overflow: hidden;

            background:
                radial-gradient(
                    circle at 85% 20%,
                    rgba(37,99,235,0.16),
                    transparent 35%
                ),
                radial-gradient(
                    circle at 10% 80%,
                    rgba(14,165,233,0.12),
                    transparent 30%
                );
        }


        .hero-container {
            max-width: 1200px;

            width: 100%;

            margin: auto;

            padding: 90px 25px;

            display: grid;

            grid-template-columns: 1.1fr 0.9fr;

            align-items: center;

            gap: 70px;
        }


        .hero-content {
            animation: fadeUp 0.8s ease;
        }


        .hero-badge {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding: 8px 13px;

            background: rgba(37,99,235,0.09);

            color: #2563eb;

            border: 1px solid rgba(37,99,235,0.15);

            border-radius: 50px;

            font-size: 12px;

            font-weight: 700;

            margin-bottom: 22px;
        }


        .hero h1 {
            font-size: clamp(40px, 5vw, 68px);

            line-height: 1.05;

            letter-spacing: -2.5px;

            margin-bottom: 24px;

            max-width: 750px;
        }


        .hero h1 span {
            color: #2563eb;
        }


        .hero-description {
            font-size: 17px;

            color: #667085;

            max-width: 650px;

            margin-bottom: 32px;
        }


        body.dark-mode .hero-description {
            color: #aebbd0;
        }


        .hero-buttons {
            display: flex;

            flex-wrap: wrap;

            gap: 13px;
        }


        .btn {
            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            padding: 13px 20px;

            border-radius: 10px;

            font-size: 14px;

            font-weight: 700;

            transition: 0.25s ease;
        }


        .btn-primary {
            background: #2563eb;
            color: white;

            box-shadow: 0 10px 25px rgba(37,99,235,0.22);
        }


        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }


        .btn-secondary {
            background: white;

            color: #172033;

            border: 1px solid #dbe2ea;
        }


        .btn-secondary:hover {
            transform: translateY(-2px);

            border-color: #2563eb;

            color: #2563eb;
        }


        body.dark-mode .btn-secondary {
            background: #111a2b;
            color: white;
            border-color: #2a3950;
        }


        /* =====================================================
           HERO CARD
        ====================================================== */

        .hero-visual {
            display: flex;
            justify-content: center;

            position: relative;
        }


        .company-card {
            width: min(430px, 100%);

            padding: 45px;

            background: rgba(255,255,255,0.75);

            backdrop-filter: blur(20px);

            border: 1px solid rgba(255,255,255,0.8);

            border-radius: 25px;

            box-shadow:
                0 25px 70px rgba(16,24,40,0.12);

            position: relative;
        }


        body.dark-mode .company-card {
            background: rgba(17,26,43,0.85);

            border-color: rgba(255,255,255,0.08);
        }


        .company-logo-large {
            width: 100px;
            height: 100px;

            margin: 0 auto 25px;

            object-fit: contain;

            border-radius: 20px;
        }


        .company-card h3 {
            text-align: center;

            font-size: 25px;

            margin-bottom: 10px;
        }


        .company-card p {
            text-align: center;

            color: #667085;

            font-size: 14px;
        }


        body.dark-mode .company-card p {
            color: #aebbd0;
        }


        .floating-circle {
            position: absolute;

            width: 80px;
            height: 80px;

            border-radius: 50%;

            background: rgba(37,99,235,0.08);

            top: -25px;
            right: -25px;
        }


        /* =====================================================
           SECTIONS
        ====================================================== */

        .section {
            padding: 100px 25px;
        }


        .section-container {
            max-width: 1200px;
            margin: auto;
        }


        .section-heading {
            text-align: center;

            max-width: 720px;

            margin: 0 auto 55px;
        }


        .section-label {
            color: #2563eb;

            font-size: 12px;

            font-weight: 800;

            text-transform: uppercase;

            letter-spacing: 1.5px;

            margin-bottom: 12px;
        }


        .section-heading h2 {
            font-size: clamp(30px, 4vw, 45px);

            line-height: 1.15;

            letter-spacing: -1.3px;

            margin-bottom: 15px;
        }


        .section-description {
            color: #667085;

            font-size: 15px;
        }


        /* =====================================================
           ABOUT
        ====================================================== */

        .about-grid {
            display: grid;

            grid-template-columns: 0.9fr 1.1fr;

            gap: 60px;

            align-items: center;
        }


        .about-image {
            min-height: 360px;

            border-radius: 25px;

            background:
                linear-gradient(
                    135deg,
                    rgba(37,99,235,0.12),
                    rgba(14,165,233,0.04)
                );

            display: flex;

            align-items: center;

            justify-content: center;

            border: 1px solid #e5eaf1;
        }


        body.dark-mode .about-image {
            border-color: #202d42;
        }


        .about-image img {
            width: 170px;
            height: 170px;

            object-fit: contain;
        }


        .about-card h2 {
            font-size: 38px;

            line-height: 1.15;

            margin-bottom: 20px;
        }


        .about-card p {
            color: #667085;

            margin-bottom: 18px;

            font-size: 15px;
        }


        body.dark-mode .about-card p {
            color: #aebbd0;
        }


        /* =====================================================
           SERVICES
        ====================================================== */

        .services-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;
        }


        .service-card {
            background: white;

            border: 1px solid #e7ecf2;

            border-radius: 18px;

            padding: 30px;

            transition: 0.3s ease;
        }


        .service-card:hover {
            transform: translateY(-7px);

            box-shadow:
                0 18px 40px rgba(16,24,40,0.08);

            border-color: rgba(37,99,235,0.25);
        }


        .service-icon {
            width: 50px;
            height: 50px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background: rgba(37,99,235,0.09);

            color: #2563eb;

            font-size: 20px;

            margin-bottom: 22px;
        }


        .service-card h3 {
            font-size: 18px;

            margin-bottom: 10px;
        }


        .service-card p {
            color: #667085;

            font-size: 14px;
        }


        body.dark-mode .service-card p {
            color: #aebbd0;
        }


        /* =====================================================
           CTA
        ====================================================== */

        .cta {
            margin: 0 25px 100px;

            max-width: 1150px;

            margin-left: auto;
            margin-right: auto;

            padding: 70px 40px;

            border-radius: 25px;

            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e3a8a
                );

            color: white;

            text-align: center;
        }


        .cta h2 {
            font-size: clamp(30px, 4vw, 45px);

            margin-bottom: 15px;
        }


        .cta p {
            max-width: 650px;

            margin: 0 auto 25px;

            color: #d6def0;
        }


        /* =====================================================
           FOOTER
        ====================================================== */

        .footer {
            background: #0b1220;

            color: white;

            padding: 35px 25px;
        }


        .footer-container {
            max-width: 1200px;

            margin: auto;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            flex-wrap: wrap;
        }


        .footer-brand {
            display: flex;

            align-items: center;

            gap: 10px;
        }


        .footer-brand img {
            width: 35px;
            height: 35px;

            object-fit: contain;
        }


        .footer-brand span {
            font-weight: 700;
        }


        .footer-info {
            color: #aebbd0;

            font-size: 13px;

            text-align: right;
        }


        #currentTime {
            margin-left: 8px;
        }


        /* =====================================================
           ANIMATION
        ====================================================== */

        @keyframes fadeUp {

            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (max-width: 900px) {

            .nav-links {
                position: absolute;

                top: 76px;
                left: 0;
                right: 0;

                background: white;

                border-bottom: 1px solid #e5eaf1;

                padding: 25px;

                flex-direction: column;

                align-items: flex-start;

                display: none;
            }


            body.dark-mode .nav-links {
                background: #0b1220;
                border-color: #202d42;
            }


            .nav-links.active {
                display: flex;
            }


            .menu-button {
                display: flex;

                align-items: center;
                justify-content: center;
            }


            .hero-container {
                grid-template-columns: 1fr;

                gap: 50px;

                text-align: center;
            }


            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }


            .hero-buttons {
                justify-content: center;
            }


            .about-grid {
                grid-template-columns: 1fr;
            }


            .services-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 600px) {

            .nav-container {
                padding: 0 15px;
            }


            .logo-text {
                display: none;
            }


            .nav-actions {
                margin-left: auto;
            }


            .hero {
                min-height: auto;
            }


            .hero-container {
                padding:
                    70px 18px
                    80px;
            }


            .hero h1 {
                font-size: 42px;

                letter-spacing: -1.8px;
            }


            .hero-description {
                font-size: 15px;
            }


            .company-card {
                padding: 35px 25px;
            }


            .section {
                padding: 75px 18px;
            }


            .about-card h2 {
                font-size: 31px;
            }


            .services-grid {
                grid-template-columns: 1fr;
            }


            .cta {
                margin:
                    0 18px
                    75px;

                padding:
                    55px 25px;
            }


            .footer-container {
                flex-direction: column;

                text-align: center;
            }


            .footer-info {
                text-align: center;
            }


            #currentTime {
                display: block;

                margin: 5px 0 0;
            }

        }

    </style>

</head>


<body>


<!-- =========================================================
     NAVIGATION
========================================================== -->

<header class="navbar">

    <div class="nav-container">


        <!-- LOGO -->

        <a href="index.php" class="logo">

            <img
                src="dngroup.png"
                alt="DN-Group Logo"
            >

            <span class="logo-text">
                <?php echo htmlspecialchars(
                    t('company_name', 'DN-Group')
                ); ?>
            </span>

        </a>


        <!-- NAVIGATION LINKS -->

        <nav>

            <ul class="nav-links" id="navLinks">

                <li>
                    <a href="index.php">
                        <?php echo htmlspecialchars(
                            t('home', 'Home')
                        ); ?>
                    </a>
                </li>

                <li>
                    <a href="about.php">
                        <?php echo htmlspecialchars(
                            t('about', 'About')
                        ); ?>
                    </a>
                </li>

                <li>
                    <a href="services.php">
                        <?php echo htmlspecialchars(
                            t('services', 'Services')
                        ); ?>
                    </a>
                </li>

                <li>
                    <a href="contact.php">
                        <?php echo htmlspecialchars(
                            t('contact', 'Contact')
                        ); ?>
                    </a>
                </li>

            </ul>

        </nav>


        <!-- ACTIONS -->

        <div class="nav-actions">


            <!-- LANGUAGE -->

            <select
                class="language-select"
                onchange="changeLanguage(this.value)"
                aria-label="Language"
            >

                <option
                    value="en"
                    <?php echo $language === 'en' ? 'selected' : ''; ?>
                >
                    EN
                </option>

                <option
                    value="rw"
                    <?php echo $language === 'rw' ? 'selected' : ''; ?>
                >
                    RW
                </option>

                <option
                    value="fr"
                    <?php echo $language === 'fr' ? 'selected' : ''; ?>
                >
                    FR
                </option>

            </select>


            <!-- THEME -->

            <button
                class="theme-button"
                id="themeButton"
                onclick="toggleTheme()"
                aria-label="Change theme"
                title="Change theme"
            >
                <i class="fa-solid fa-moon"></i>
            </button>


            <!-- MOBILE MENU -->

            <button
                class="menu-button"
                onclick="toggleMenu()"
                aria-label="Menu"
            >
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>

    </div>

</header>


<!-- =========================================================
     HERO
========================================================== -->

<main>

<section class="hero">

    <div class="hero-container">


        <div class="hero-content">


            <div class="hero-badge">

                <i class="fa-solid fa-circle-check"></i>

                <?php echo htmlspecialchars(
                    t(
                        'hero_badge',
                        'Professional • Reliable • Innovative'
                    )
                ); ?>

            </div>


            <h1>

                <?php echo htmlspecialchars(
                    t(
                        'hero_title',
                        'Building solutions for a better future'
                    )
                ); ?>

                <span>
                    <?php echo htmlspecialchars(
                        t(
                            'hero_highlight',
                            'with DN-Group'
                        )
                    ); ?>
                </span>

            </h1>


            <p class="hero-description">

                <?php echo htmlspecialchars(
                    t(
                        'company_description',
                        'DN-Group is a modern company committed to providing professional services, innovative solutions and lasting value to our clients.'
                    )
                ); ?>

            </p>


            <div class="hero-buttons">

                <a
                    href="services.php"
                    class="btn btn-primary"
                >

                    <?php echo htmlspecialchars(
                        t('discover_services', 'Discover Our Services')
                    ); ?>

                    <i class="fa-solid fa-arrow-right"></i>

                </a>


                <a
                    href="contact.php"
                    class="btn btn-secondary"
                >

                    <i class="fa-regular fa-envelope"></i>

                    <?php echo htmlspecialchars(
                        t('contact_us', 'Contact Us')
                    ); ?>

                </a>

            </div>


        </div>


        <!-- HERO VISUAL -->

        <div class="hero-visual">

            <div class="company-card">

                <div class="floating-circle"></div>


                <img
                    src="dngroup.png"
                    alt="DN-Group"
                    class="company-logo-large"
                >


                <h3>

                    <?php echo htmlspecialchars(
                        t('company_name', 'DN-Group')
                    ); ?>

                </h3>


                <p>

                    <?php echo htmlspecialchars(
                        t(
                            'company_tagline',
                            'Professional solutions. Reliable service. Lasting value.'
                        )
                    ); ?>

                </p>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     ABOUT PREVIEW
========================================================== -->

<section class="section">

    <div class="section-container">

        <div class="about-grid">


            <div class="about-image">

                <img
                    src="dngroup.png"
                    alt="DN-Group"
                >

            </div>


            <div class="about-card">

                <div class="section-label">

                    <?php echo htmlspecialchars(
                        t('about_label', 'About Us')
                    ); ?>

                </div>


                <h2>

                    <?php echo htmlspecialchars(
                        t(
                            'about_title',
                            'A company focused on excellence and innovation'
                        )
                    ); ?>

                </h2>


                <p>

                    <?php echo htmlspecialchars(
                        t(
                            'company_description',
                            'DN-Group is a modern company committed to providing professional services, innovative solutions and lasting value to our clients.'
                        )
                    ); ?>

                </p>


                <p>

                    <?php echo htmlspecialchars(
                        t(
                            'about_text',
                            'Our goal is to create trusted solutions that respond to the needs of our clients while maintaining professionalism, quality and integrity.'
                        )
                    ); ?>

                </p>


                <a
                    href="about.php"
                    class="btn btn-primary"
                >

                    <?php echo htmlspecialchars(
                        t('learn_more', 'Learn More')
                    ); ?>

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     SERVICES PREVIEW
========================================================== -->

<section class="section">

    <div class="section-container">


        <div class="section-heading">

            <div class="section-label">

                <?php echo htmlspecialchars(
                    t('services_label', 'What We Do')
                ); ?>

            </div>


            <h2>

                <?php echo htmlspecialchars(
                    t(
                        'services_title',
                        'Our professional services'
                    )
                ); ?>

            </h2>


            <p class="section-description">

                <?php echo htmlspecialchars(
                    t(
                        'services_description',
                        'We provide professional services and practical solutions designed to help individuals and organizations achieve their goals.'
                    )
                ); ?>

            </p>

        </div>


        <div class="services-grid">


            <!-- SERVICE 1 -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fa-solid fa-lightbulb"></i>

                </div>


                <h3>

                    <?php echo htmlspecialchars(
                        t(
                            'service_one_title',
                            'Innovative Solutions'
                        )
                    ); ?>

                </h3>


                <p>

                    <?php echo htmlspecialchars(
                        t(
                            'service_one_text',
                            'Modern and practical solutions designed around the needs of our clients.'
                        )
                    ); ?>

                </p>

            </div>


            <!-- SERVICE 2 -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fa-solid fa-briefcase"></i>

                </div>


                <h3>

                    <?php echo htmlspecialchars(
                        t(
                            'service_two_title',
                            'Professional Services'
                        )
                    ); ?>

                </h3>


                <p>

                    <?php echo htmlspecialchars(
                        t(
                            'service_two_text',
                            'Professional services delivered with quality, reliability and attention to detail.'
                        )
                    ); ?>

                </p>

            </div>


            <!-- SERVICE 3 -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fa-solid fa-chart-line"></i>

                </div>


                <h3>

                    <?php echo htmlspecialchars(
                        t(
                            'service_three_title',
                            'Business Growth'
                        )
                    ); ?>

                </h3>


                <p>

                    <?php echo htmlspecialchars(
                        t(
                            'service_three_text',
                            'Solutions that help our clients improve performance and achieve sustainable growth.'
                        )
                    ); ?>

                </p>

            </div>


        </div>

    </div>

</section>


<!-- =========================================================
     CALL TO ACTION
========================================================== -->

<section class="cta">

    <h2>

        <?php echo htmlspecialchars(
            t(
                'cta_title',
                'Let us build something great together'
            )
        ); ?>

    </h2>


    <p>

        <?php echo htmlspecialchars(
            t(
                'cta_text',
                'Have a question or want to work with us? Get in touch with DN-Group today.'
            )
        ); ?>

    </p>


    <a
        href="contact.php"
        class="btn btn-primary"
    >

        <?php echo htmlspecialchars(
            t('contact_us', 'Contact Us')
        ); ?>

        <i class="fa-solid fa-arrow-right"></i>

    </a>

</section>


</main>


<!-- =========================================================
     FOOTER
========================================================== -->

<footer class="footer">

    <div class="footer-container">


        <div class="footer-brand">

            <img
                src="dngroup.png"
                alt="DN-Group"
            >

            <span>
                DN-Group
            </span>

        </div>


        <div class="footer-info">

            <span>

                <?php echo htmlspecialchars(
                    t(
                        'powered_by',
                        'Powered by DN-Group'
                    )
                ); ?>

                &nbsp; • &nbsp;

                <?php echo htmlspecialchars(
                    t(
                        'all_rights_reserved',
                        'All rights reserved'
                    )
                ); ?>

                &nbsp; • &nbsp;

                <span id="currentTime">
                    --
                </span>

            </span>

        </div>

    </div>

</footer>


<!-- =========================================================
     JAVASCRIPT
========================================================== -->

<script>


/* =========================================================
   LANGUAGE
========================================================= */

function changeLanguage(language) {

    const currentUrl = new URL(window.location.href);

    currentUrl.searchParams.set("lang", language);

    window.location.href = currentUrl.toString();

}


/* =========================================================
   MOBILE MENU
========================================================= */

function toggleMenu() {

    const nav = document.getElementById("navLinks");

    nav.classList.toggle("active");

}


/* =========================================================
   THEME
========================================================= */

const savedTheme = localStorage.getItem("dn_theme");

const themeButton = document.getElementById("themeButton");


if (savedTheme === "dark") {

    document.body.classList.add("dark-mode");

    themeButton.innerHTML =
        '<i class="fa-solid fa-sun"></i>';

}


function toggleTheme() {

    document.body.classList.toggle("dark-mode");


    const darkMode =
        document.body.classList.contains("dark-mode");


    if (darkMode) {

        localStorage.setItem(
            "dn_theme",
            "dark"
        );

        themeButton.innerHTML =
            '<i class="fa-solid fa-sun"></i>';

    } else {

        localStorage.setItem(
            "dn_theme",
            "light"
        );

        themeButton.innerHTML =
            '<i class="fa-solid fa-moon"></i>';

    }

}


/* =========================================================
   CURRENT TIME
========================================================= */

function updateTime() {

    const now = new Date();


    const time =
        now.toLocaleTimeString(
            [],
            {
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit"
            }
        );


    document.getElementById(
        "currentTime"
    ).textContent = time;

}


updateTime();

setInterval(
    updateTime,
    1000
);


/* =========================================================
   CLOSE MOBILE MENU AFTER CLICK
========================================================= */

document.querySelectorAll(
    "#navLinks a"
).forEach(function(link) {

    link.addEventListener(
        "click",
        function() {

            document
                .getElementById("navLinks")
                .classList.remove("active");

        }
    );

});


</script>


</body>

</html>
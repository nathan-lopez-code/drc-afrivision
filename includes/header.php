<!DOCTYPE html>

<?php  $currentPage = basename($_SERVER['PHP_SELF']); ?>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="DRC-AfriVision">
    <meta name="description" content="DRC-AfriVision est un think tank stratégique et indépendant dédié à l'analyse et à la proposition de solutions innovantes pour le développement durable en RDC et en Afrique.">

    <meta property="og:title" content="DRC-AfriVision - Penser l'Afrique, Agir pour la RDC">
    <meta property="og:description" content="Un think tank stratégique et indépendant pour le développement durable en RDC et en Afrique.">
    <meta property="og:image" content="https://www.drc-afrivision.com/assets/images/logo-black.png">
    <meta property="og:url" content="https://www.drc-afrivision.com">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="DRC-AfriVision - Penser l'Afrique, Agir pour la RDC">
    <meta name="twitter:description" content="Un think tank stratégique et indépendant pour le développement durable en RDC et en Afrique.">
    <meta name="twitter:image" content="https://www.drc-afrivision.com/assets/images/logo-black.png">

    <title>

        DRC-AfriVision -
        <?php
            if ($currentPage == "index.php"){
                echo "Penser l'Afrique, Agir pour la RDC";
            }
            elseif ($currentPage == "about.php"){
                echo "Apropos";
            }
            elseif ($currentPage == "contact.php"){
                echo "Contact";
            }
            elseif ($currentPage == "domaines.php"){
                echo "Domaines";
            }

        ?>
        </title>
    <link rel="shortcut icon" href="../assets/images/logo-green.png">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/animate.css">
    <link rel="stylesheet" href="../assets/css/magnific-popup.css">
    <link rel="stylesheet" href="../assets/css/meanmenu.css">
    <link rel="stylesheet" href="../assets/css/slick.css">
    <link rel="stylesheet" href="../assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="../assets/css/nice-select.css">
    <link rel="stylesheet" href="../assets/css/main.css">
</head>

<body>

    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                        <span data-text-preloader="D" class="letters-loading">
                            D
                        </span>
                <span data-text-preloader="R" class="letters-loading">
                            R
                        </span>
                <span data-text-preloader="C" class="letters-loading">
                            C
                        </span>
                <span data-text-preloader="-" class="letters-loading">
                            -
                        </span>
                <span data-text-preloader="A" class="letters-loading">
                            A
                        </span>
                <span data-text-preloader="F" class="letters-loading">
                            F
                        </span>
                <span data-text-preloader="R" class="letters-loading">
                            R
                        </span>
                <span data-text-preloader="I" class="letters-loading">
                            I
                        </span>
                <span data-text-preloader="V" class="letters-loading">
                            V
                        </span>
                <span data-text-preloader="I" class="letters-loading">
                            I
                        </span>
                <span data-text-preloader="S" class="letters-loading">
                            S
                        </span>
                <span data-text-preloader="I" class="letters-loading">
                            I
                        </span>
                <span data-text-preloader="O" class="letters-loading">
                            O
                        </span>
                <span data-text-preloader="N" class="letters-loading">
                            N
                        </span>
            </div>
            <p class="text-center">Chargement en cours</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!--<< Mouse Cursor Start >>-->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!-- Offcanvas Area Start -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="../index.php">
                                <img src="../assets/images/logo-black.png" style="max-width: 50px;" alt="DRC-AfriVision logo">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <p class="d-none d-xl-block">
                        DRC-AfriVision est un think tank stratégique et indépendant dédié à l'analyse des dynamiques socio-économiques et politiques en RDC et en Afrique. Nous sommes un laboratoire d'idées et un catalyseur de solutions pour le développement durable, la bonne gouvernance et l'intégration économique du continent.
                    </p>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <h4>Informations de contact</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="https://www.google.com/maps/place/Galerie+Felicite,+20+De+la+Paix,+Gombe,+Kinshasa,+Congo+(R%C3%A9p.+d%C3%A9m.)/@-4.3213593,15.313018,17z/data=!3m1!4b1!4m6!3m5!1s0x19c35f0f3e69a03b:0x5248107c1b504620!8m2!3d-4.3213593!4d15.3155929!16s%2Fg%2F11c6d860j0?entry=ttu">
                                        Gallérie Félicité, 20, De la Paix, Gombe
                                    </a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="mailto:infosdrcafrivision@gmail.com">
                                        <span>infosdrcafrivision@gmail.com</span>
                                    </a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-phone"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="tel:+243818291857">
                                        +243 818291857
                                    </a>
                                </div>
                            </li>
                        </ul>
                        <div class="header-button mt-4">
                            <a href="../contact.php" class="theme-btn text-center">
                                <span>Contactez-nous<i class="fas fa-chevron-right"></i></span>
                            </a>
                        </div>
                        <div class="social-icon d-flex align-items-center">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Top Start -->
    <div class="header-top-section-3">
        <div class="container-fluid" style="padding-right: 15px; padding-left: 15px;">
            <div class="header-top-wrapper style-2 style-3">
                <div class="top-left">
                    <ul class="contact-list">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            Gallérie Félicité, 20, De la Paix, Gombe
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:infosdrcafrivision@gmail.com" class="line-none">infosdrcafrivision@gmail.com</a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+243818291857" class="line-none">+243 818291857</a>
                        </li>
                    </ul>
                </div>
                <div class="top-right">
                    <div class="social-icon d-flex align-items-center">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Area Start -->
    <header class="header-section-3">
        <div id="header-sticky" class="header-3">
            <div class="container-fluid">
                <div class="mega-menu-wrapper">
                    <div class="header-main">
                        <div class="logo col-3">
                            <a href="../index.php" class="header-logo">
                                <img src="../assets/images/logo-black.png" style="max-width: 25%" alt="Logo DRC-AfriVision">
                            </a>
                        </div>
                        <div class="header-left">
                            <div class="mean__menu-wrapper">
                                <div class="main-menu">
                                    <nav id="mobile-menu">
                                        <ul>
                                            <li >
                                                <a <?php if ($currentPage == "index.php"){echo "style='color :#42DD5CFF'";}?> href="../index.php">Accueil</a>
                                            </li>
                                            <li class="has-dropdown">
                                                <a <?php if ($currentPage == "domaines.php"){echo "style='color :#42DD5CFF'";}?> href="../domaines.php">
                                                    Domaines d'intervention
                                                    <i class="fas fa-angle-down"></i>
                                                </a>
                                                <ul class="submenu">
                                                    <li><a href="../domaines.php#gouvernance">Gouvernance & Politiques Publiques</a></li>
                                                    <li><a href="../domaines.php#economie">Économie & Développement Durable</a></li>
                                                    <li><a href="../domaines.php#diplomatie">Diplomatie & Relations Internationales</a></li>
                                                    <li><a href="../domaines.php#innovation">Innovation & Transformation Digitale</a></li>
                                                    <li><a href="../domaines.php#environnement">Environnement & Ressources Naturelles</a></li>
                                                    <li><a href="../domaines.php#securite">Sécurité & Stabilité</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a <?php if ($currentPage == "about.php"){echo "style='color :#42DD5CFF'";}?> href="../about.php">À propos</a>
                                            </li>
                                            <li>
                                                <a <?php if ($currentPage == "projet.php"){echo "style='color :#42DD5CFF'";}?> href="../projet.php">Projets</a>
                                            </li>

                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="header-right d-flex justify-content-end align-items-center">
                            <div class="header-button">
                                <a href="../contact.php" class="theme-btn theme-btn-2">
                                    <span>
                                        Contactez-nous
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </a>
                            </div>

                            <div class="header__hamburger d-xl-block my-auto">
                                <div class="sidebar__toggle">
                                    <div class="header-bar">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
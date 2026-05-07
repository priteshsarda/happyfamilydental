<?php
$isHomeActive = url_is('/');
$isAboutActive = url_is('about-us');
$isKidsDentistryActive = url_is('services/kids-dentistry');
$isFamilyDentistryActive = url_is('services/family-dentistry');
$isOrthodonticsActive = url_is('services/orthodontics');
$isLaserTongueTieActive = url_is('services/laser-tongue-tie-surgery');
$isServicesActive = $isKidsDentistryActive || $isFamilyDentistryActive || $isOrthodonticsActive || $isLaserTongueTieActive || url_is('services');
$isContactActive = url_is('contact');
$isBookAppointmentActive = url_is('book-appointment');

$seoTitle = trim((string) ($title ?? 'Happy Family Dental Clinic'));
$seoDescription = trim((string) ($metaDescription ?? 'Happy Family Dental Clinic provides kids dentistry, family dentistry, braces, orthodontics, and laser tongue tie treatment across Pune.'));
$seoKeywords = trim((string) ($metaKeywords ?? 'dentist in Pune, kids dentist Pune, family dentist Pune, orthodontist Pune'));
$seoCanonicalUrl = (string) ($canonicalUrl ?? current_url());
$seoRobots = trim((string) ($metaRobots ?? 'index, follow'));
$seoOgType = trim((string) ($ogType ?? 'website'));
$seoOgImage = (string) ($ogImage ?? base_url('assets/frontend/images/logo/logo.webp'));
$seoOgImageAlt = trim((string) ($ogImageAlt ?? $seoTitle));
$seoTwitterCard = trim((string) ($twitterCard ?? 'summary_large_image'));
$seoLocale = trim((string) ($ogLocale ?? 'en_IN'));
$bookAppointmentUrl = base_url('contact') . '#contact-locations';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($seoTitle) ?></title>
    <meta name="description" content="<?= esc($seoDescription, 'attr') ?>">
    <?php if ($seoKeywords !== ''): ?>
        <meta name="keywords" content="<?= esc($seoKeywords, 'attr') ?>">
    <?php endif; ?>
    <meta name="robots" content="<?= esc($seoRobots, 'attr') ?>">
    <meta name="author" content="Happy Family Dental Clinic">
    <link rel="canonical" href="<?= esc($seoCanonicalUrl, 'attr') ?>">
    <meta property="og:locale" content="<?= esc($seoLocale, 'attr') ?>">
    <meta property="og:type" content="<?= esc($seoOgType, 'attr') ?>">
    <meta property="og:title" content="<?= esc($seoTitle, 'attr') ?>">
    <meta property="og:description" content="<?= esc($seoDescription, 'attr') ?>">
    <meta property="og:url" content="<?= esc($seoCanonicalUrl, 'attr') ?>">
    <meta property="og:site_name" content="Happy Family Dental Clinic">
    <meta property="og:image" content="<?= esc($seoOgImage, 'attr') ?>">
    <meta property="og:image:alt" content="<?= esc($seoOgImageAlt, 'attr') ?>">
    <meta name="twitter:card" content="<?= esc($seoTwitterCard, 'attr') ?>">
    <meta name="twitter:title" content="<?= esc($seoTitle, 'attr') ?>">
    <meta name="twitter:description" content="<?= esc($seoDescription, 'attr') ?>">
    <meta name="twitter:image" content="<?= esc($seoOgImage, 'attr') ?>">
    <link rel="icon" type="image/png" href="<?= base_url('assets/frontend/images/logo/logo.webp') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.1/css/lightgallery.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/main.css') ?>">
    <?= $this->renderSection('head') ?>
</head>

<body>
    <header class="site-header">
        <div class="container">
            <nav class="navbar navbar-expand-lg p-0">
                <a class="site-logo" href="<?= base_url('/') ?>">
                    <img src="<?= base_url('assets/frontend/images/logo/logo.webp') ?>" alt="Happy Family Dental Clinic"
                        class="img-fluid">
                </a>

                <a class="btn btn-primary header-appointment-btn d-lg-none" href="<?= esc($bookAppointmentUrl, 'attr') ?>">
                    Book Appointment
                </a>

                <button class="nav-toggler navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="nav-menu navbar-nav ms-auto align-items-lg-center">
                        <li>
                            <a class="nav-link <?= $isHomeActive ? 'active' : '' ?>" href="<?= base_url('/') ?>">Home</a>
                        </li>
                        <li>
                            <a class="nav-link <?= $isAboutActive ? 'active' : '' ?>"
                                href="<?= base_url('about-us') ?>">About Us</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link <?= $isServicesActive ? 'active' : '' ?>" href="#"
                                id="servicesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                Services <i class="fa-solid fa-chevron-down ms-1 dropdown-icon"></i>
                            </a>

                            <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                                <li>
                                    <a class="dropdown-item <?= $isKidsDentistryActive ? 'active' : '' ?>" href="<?= base_url('services/kids-dentistry') ?>">
                                        Kids Dentistry
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item <?= $isFamilyDentistryActive ? 'active' : '' ?>" href="<?= base_url('services/family-dentistry') ?>">
                                        Family Dentistry
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item <?= $isOrthodonticsActive ? 'active' : '' ?>" href="<?= base_url('services/orthodontics') ?>">
                                        Orthodontics
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item <?= $isLaserTongueTieActive ? 'active' : '' ?>"
                                        href="<?= base_url('services/laser-tongue-tie-surgery') ?>">
                                        Laser Tongue Tie Surgery
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a class="nav-link <?= $isContactActive ? 'active' : '' ?>"
                                href="<?= base_url('contact') ?>">Contact</a>
                        </li>
                        <li class="ms-lg-4 mt-3 mt-lg-0 d-none d-lg-block">
                            <a class="btn btn-primary header-appointment-btn <?= $isBookAppointmentActive ? 'active' : '' ?>"
                                href="<?= esc($bookAppointmentUrl, 'attr') ?>">
                                Book Appointment
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <?= $this->renderSection('banner') ?>
    <?= $this->renderSection('content') ?>

    <footer class="site-footer">
        <div class="footer-atmosphere" aria-hidden="true">
            <span class="footer-orb footer-orb-one"></span>
            <span class="footer-orb footer-orb-two"></span>
            <span class="footer-grid"></span>
            <span class="footer-dots footer-dots-left"></span>
            <span class="footer-dots footer-dots-right"></span>
            <span class="footer-arc footer-arc-one"></span>
            <span class="footer-wave footer-wave-one"></span>
            <span class="footer-wave footer-wave-two"></span>
            <span class="footer-symbol footer-symbol-tooth"><i class="fa-solid fa-tooth"></i></span>
            <span class="footer-symbol footer-symbol-plus"><i class="fa-solid fa-plus"></i></span>
        </div>
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-4 col-md-6 footer-brand-col">
                    <a href="<?= base_url('/') ?>" class="footer-logo mb-3 d-inline-block">
                        <img src="<?= base_url('assets/frontend/images/logo/logo-transperant.png') ?>"
                            alt="DentalCare Clinic" class="img-fluid">
                    </a>

                    <p class="mb-3">
                        Your trusted dental clinic for kids, braces, tongue tie care, and family dentistry across
                        Pune, with a focus on comfort, clarity, and compassionate treatment.
                    </p>

                    <div class="footer-note">
                        <i class="fa-solid fa-tooth"></i>
                        <span>Comfort-first care with modern technology and a friendly clinical team.</span>
                    </div>

                    <div class="footer-social">
                        <a href="#" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" target="_blank" rel="noopener"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="https://wa.me/918600100430" target="_blank" rel="noopener" class="whatsapp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-heading">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="<?= base_url('/') ?>">Home</a></li>
                        <li><a href="<?= base_url('about-us') ?>">About Us</a></li>

                        <li><a href="<?= base_url('contact') ?>">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-heading">Our Services</h5>
                    <ul class="footer-links">
                        <li>
                            <a href="<?= base_url('services/kids-dentistry') ?>">
                                Kids Dentistry
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('services/family-dentistry') ?>">
                                Family Dentistry
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('services/orthodontics') ?>">
                                Orthodontics
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('services/laser-tongue-tie-surgery') ?>">
                                Laser Tongue Tie Surgery
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-heading">Our Locations</h5>
                    <ul class="footer-links footer-location-links">
                        <li>
                            <a href="https://www.google.com/maps/search/?api=1&query=Happy+Kid+Dental+Clinic+Children+Dentist+Orthodontics+Tongue+Tie+Center+Kharadi+Pune"
                                target="_blank" rel="noopener">
                                Kharadi
                            </a>
                        </li>
                        <li>
                            <a href="https://www.google.com/maps/search/?api=1&query=Happy+Kid+Dental+Clinic+Hadapsar+Pune"
                                target="_blank" rel="noopener">
                                Hadapsar
                            </a>
                        </li>
                        <li>
                            <a href="https://www.google.com/maps/search/?api=1&query=Happy+Kid+and+Family+Dental+Clinic+Keshav+Nagar+Pune"
                                target="_blank" rel="noopener">
                                Keshav Nagar
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-heading">We're Available</h5>
                    <ul class="footer-links footer-hours-list">
                        <li><strong>Monday - Sunday</strong><br>10:00 AM - 09:00 PM</li>

                    </ul>
                </div>
            </div>

            <div class="footer-divider"></div>
            <div class="row justify-content-center mt-4">
                <div class="col-md-12">
                    <p class="mb-0 copyright text-center">
                        &copy; <?= date('Y') ?> Happy Family Dental Clinic. All Rights Reserved.
                        Designed & Developed by <a href="https://rudronix.in/" target="_blank" class="text-white">Rudronix Software Solutions</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.1/lightgallery.min.js"></script>
    <script src="<?= base_url('assets/frontend/js/main.js') ?>"></script>
</body>

</html>

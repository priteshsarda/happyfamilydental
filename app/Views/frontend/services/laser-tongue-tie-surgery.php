<?= $this->extend('frontend/layouts/main') ?>

<?php
$internalPageTitle = 'Laser Tongue Tie Surgery';
$internalBreadcrumbs = [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'Services'],
    ['label' => 'Laser Tongue Tie Surgery'],
];

$tongueTieAspects = [
    [
        'icon' => 'fa-baby',
        'title' => 'Feeding support',
        'description' => 'Treatment can help when tongue tie or lip tie affects breastfeeding, latch quality, and feeding comfort.',
    ],
    [
        'icon' => 'fa-comments',
        'title' => 'Speech support',
        'description' => 'Improved tongue mobility can support clearer pronunciation and reduce speech difficulties as a child grows.',
    ],
    [
        'icon' => 'fa-child-reaching',
        'title' => 'Oral development care',
        'description' => 'Early treatment can help support healthier mouth function, jaw development, and everyday oral movement.',
    ],
    [
        'icon' => 'fa-wand-magic-sparkles',
        'title' => 'Laser release procedure',
        'description' => 'Laser tongue tie release is a precise treatment option designed for comfort, efficiency, and smoother healing.',
    ],
    [
        'icon' => 'fa-heart-pulse',
        'title' => 'Child-friendly approach',
        'description' => 'A calm, supportive environment helps children and parents feel more comfortable during treatment.',
    ],
];

$importanceItems = [
    [
        'icon' => 'fa-bottle-water',
        'title' => 'Helps Feeding Difficulties',
        'description' => 'In infants, tongue tie may cause poor latch, prolonged feeding time, and discomfort during breastfeeding.',
    ],
    [
        'icon' => 'fa-comment-dots',
        'title' => 'Supports Speech Development',
        'description' => 'Untreated restriction can contribute to unclear pronunciation and difficulty producing certain sounds.',
    ],
    [
        'icon' => 'fa-teeth',
        'title' => 'Protects Oral Growth And Hygiene',
        'description' => 'Treatment can help reduce risks related to mouth breathing, jaw development problems, tooth gaps, and oral hygiene challenges.',
    ],
];

$whySpecialItems = [
    [
        'icon' => 'fa-wand-magic-sparkles',
        'title' => 'Laser Surgery - World\'s Best Triple Wavelength Diode Laser',
        'description' => 'Advanced laser technology supports precise tongue tie treatment with a gentle and efficient approach.',
    ],
    [
        'icon' => 'fa-award',
        'title' => '15+ Years Of Experience',
        'description' => 'Years of focused clinical experience support confident care and a smoother treatment journey for families.',
    ],
    [
        'icon' => 'fa-droplet',
        'title' => 'Blood Less Surgery',
        'description' => 'Laser-assisted treatment is designed to reduce bleeding and make the procedure more comfortable.',
    ],
    [
        'icon' => 'fa-scissors',
        'title' => 'Stitch Less Surgery',
        'description' => 'The procedure is planned to be minimally invasive and often avoids the need for stitches.',
    ],
    [
        'icon' => 'fa-heart-pulse',
        'title' => 'Faster Wound Healing',
        'description' => 'Laser treatment can support cleaner tissue response and a quicker recovery experience.',
    ],
    [
        'icon' => 'fa-face-smile',
        'title' => 'Painless',
        'description' => 'We focus on making treatment as gentle and comfortable as possible for children and parents.',
    ],
    [
        'icon' => 'fa-shield-virus',
        'title' => 'No Infection',
        'description' => 'A precise laser-based approach helps support a cleaner treatment field and lower infection risk.',
    ],
    [
        'icon' => 'fa-user-nurse',
        'title' => 'Trained Staff',
        'description' => 'Our trained team supports children and families with calm guidance before, during, and after treatment.',
    ],
];

$serviceGalleryImages = [
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-1.jpeg',
        'alt' => 'Laser tongue tie treatment consultation and assessment',
        'title' => 'Careful Assessment',
        'description' => 'Each visit begins with a focused evaluation to understand feeding, speech, or mobility concerns.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-2.jpeg',
        'alt' => 'Laser tongue tie release procedure setup for children',
        'title' => 'Laser Precision',
        'description' => 'Laser-assisted treatment supports a precise, gentle approach designed around comfort and efficiency.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-3.jpeg',
        'alt' => 'Child-friendly tongue tie surgery support at the clinic',
        'title' => 'Child-Friendly Support',
        'description' => 'A calm and reassuring environment helps children and parents feel more at ease during treatment.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-4.jpeg',
        'alt' => 'Tongue tie release care focused on oral movement and function',
        'title' => 'Better Oral Function',
        'description' => 'Treatment can help improve tongue mobility and support healthier everyday oral movement.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-5.jpeg',
        'alt' => 'Laser tongue tie surgery care for feeding and speech support',
        'title' => 'Feeding And Speech Support',
        'description' => 'Early care may reduce challenges related to latch, feeding comfort, and speech development.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-6.jpeg',
        'alt' => 'Laser tongue tie treatment image six',
        'title' => 'Comfort-Focused Care',
        'description' => 'Every step of treatment is planned to keep children comfortable and families reassured.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-7.jpeg',
        'alt' => 'Laser tongue tie treatment image seven',
        'title' => 'Gentle Laser Procedure',
        'description' => 'Laser-assisted care supports a precise and minimally invasive treatment experience.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-8.jpeg',
        'alt' => 'Laser tongue tie treatment image eight',
        'title' => 'Family-Friendly Support',
        'description' => 'Our team guides parents and children with calm communication throughout the visit.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-9.jpeg',
        'alt' => 'Laser tongue tie treatment image nine',
        'title' => 'Better Mobility Support',
        'description' => 'Treatment is focused on improving tongue movement for feeding, speech, and oral development.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/laser-tongue-tie-surgery/tongue-tie-10.jpeg',
        'alt' => 'Laser tongue tie treatment image ten',
        'title' => 'Healing With Confidence',
        'description' => 'Care planning is designed to support smoother recovery and better everyday function after treatment.',
    ],

];
?>

<?= $this->section('banner') ?>
<?= view('frontend/includes/internal-page-banner', [
    'internalPageTitle' => $internalPageTitle,
    'internalBreadcrumbs' => $internalBreadcrumbs,
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<main class="kids-service-page">
    <section class="kids-service-hero">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Service</span>
                <h2 class="section-title mb-3">Laser Tongue Tie Surgery</h2>
                <div class="section-subtitle laser-service-hero-credentials">
                    <strong class="laser-service-hero-name">Dr. PRANIL Survashe</strong>
                    <span class="laser-service-hero-role">Certified Laser Tongue Tie Specialist</span>
                    <span class="laser-service-hero-badge">Best Tongue Tie Center in India</span>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-12">
                    <div class="kids-service-copy">
                        <p class="kids-service-lead">
                            Treatment is often recommended because tongue tie or lip tie can interfere with essential
                            functions like feeding, speech, and oral development. Early care can make everyday movement
                            more comfortable and support healthier growth.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row align-items-start g-5 mt-1">
                <div class="col-12">
                    <div class="kids-service-special-group kids-service-special-group-kids">
                        <div class="section-heading text-center kids-service-special-heading">
                            <span class="section-kicker">Why We Are Best</span>
                        </div>

                        <div class="kids-service-special-badges row g-4">
                            <?php foreach ($whySpecialItems as $item): ?>
                                <div class="col-md-6 col-xl-4">
                                    <article class="kids-service-special-badge kids-service-special-badge-kids">
                                        <div class="kids-service-special-badge-icon">
                                            <i class="fa-solid <?= esc($item['icon']) ?>"></i>
                                        </div>
                                        <span><?= esc($item['title']) ?></span>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?= view('frontend/includes/service-gallery', [
        'serviceGalleryKicker' => 'Treatment Gallery',
        'serviceGalleryTitle' => 'A closer look at laser tongue tie care.',
        'serviceGallerySubtitle' => 'Real treatment visuals highlight the gentle, precise, and child-focused approach used throughout laser tongue tie care.',
        'serviceGalleryImages' => $serviceGalleryImages,
    ]) ?>

    <section class="kids-service-hero pt-0 mt-3">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Service Highlights</span>
                <h2 class="section-title mb-3">Care designed for comfort, function, and confident smiles.</h2>
            </div>

            <div class="row align-items-start g-5 mt-1">
                <div class="col-lg-6">
                    <div class="kids-service-copy">
                        <div class="kids-service-aspects">
                            <?php foreach ($tongueTieAspects as $aspect): ?>
                                <article class="kids-service-aspect">
                                    <div class="kids-service-aspect-icon">
                                        <i class="fa-solid <?= esc($aspect['icon']) ?>"></i>
                                    </div>
                                    <div>
                                        <h3><?= esc($aspect['title']) ?></h3>
                                        <p><?= esc($aspect['description']) ?></p>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="kids-service-visual-wrap">
                        <div class="kids-service-visual">
                            <img src="<?= base_url('assets/frontend/images/speciality/laser-tongue-tie-surgery/hero-visual.png') ?>"
                                alt="Laser tongue tie surgery consultation at Happy Family Dental Clinic">
                        </div>

                        <div class="kids-service-visual-note">
                            <img src="<?= base_url('assets/frontend/images/speciality/laser-.png') ?>"
                                alt="Laser tongue tie surgery badge">
                            <div>
                                <strong>Gentle care with laser precision</strong>
                                <span>Child-focused tongue tie treatment designed to support feeding, speech, and healthy oral development.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="kids-service-section">
        <div class="container">
            <div class="kids-service-panel">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <div class="kids-service-feature-media">
                            <img src="<?= base_url('assets/frontend/images/speciality/laser-tongue-tie-surgery/why-important.png') ?>"
                                alt="Child-friendly laser tongue tie treatment environment">
                            <div class="kids-service-feature-chip">
                                <i class="fa-solid fa-heart-pulse"></i>
                                <span>Early treatment can improve everyday comfort</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="section-heading text-start mb-0 kids-service-panel-heading">
                            <span class="section-kicker">Why It&rsquo;s Important</span>
                            <h2 class="section-title mb-3">When tongue tie is left untreated, it can affect feeding, speech, and oral development.</h2>
                            <p class="section-subtitle">
                                In infants, it may lead to breastfeeding difficulties, poor latch, prolonged feeding
                                time, and discomfort for the mother. As children grow, it may contribute to speech
                                difficulties, mouth breathing, jaw development concerns, and dental issues.
                            </p>
                        </div>

                        <p class="kids-service-panel-copy">
                            Timely treatment helps reduce functional challenges and supports healthier oral movement,
                            clearer speech development, and better long-term growth.
                        </p>
                    </div>
                </div>

                <div class="kids-service-benefits-row">
                    <div class="row g-4">
                        <?php foreach ($importanceItems as $item): ?>
                            <div class="col-md-6 col-xl-4">
                                <article class="kids-service-benefit-card">
                                    <div class="kids-service-benefit-icon">
                                        <i class="fa-solid <?= esc($item['icon']) ?>"></i>
                                    </div>
                                    <h3><?= esc($item['title']) ?></h3>
                                    <p><?= esc($item['description']) ?></p>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section py-5 bg-white">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Video Testimonials</span>
                <h2 class="section-title mb-3">Patient Speaks</h2>
                <p class="section-subtitle">Watch short patient stories and treatment experiences from families who visited
                    our clinic.</p>
            </div>
            <div class="owl-carousel patient-carousel">
                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/Y-sXVAsYSTw-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="Y-sXVAsYSTw">
                        <div class="play-btn" data-video="Y-sXVAsYSTw">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/jhNGXIvicJk-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="jhNGXIvicJk">
                        <div class="play-btn" data-video="jhNGXIvicJk">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/wfRRVK86du0-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="wfRRVK86du0">
                        <div class="play-btn" data-video="wfRRVK86du0">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/00XHi6HGuFw-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="00XHi6HGuFw">
                        <div class="play-btn" data-video="00XHi6HGuFw">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/8xvlW1LicXc-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="8xvlW1LicXc">
                        <div class="play-btn" data-video="8xvlW1LicXc">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/ocNR5GXhSwI-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="ocNR5GXhSwI">
                        <div class="play-btn" data-video="ocNR5GXhSwI">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/GZJ5krMasKs-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="GZJ5krMasKs">
                        <div class="play-btn" data-video="GZJ5krMasKs">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>

                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/iVgIU_kpVyY-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="iVgIU_kpVyY">
                        <div class="play-btn" data-video="iVgIU_kpVyY">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>

                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/Pt5pRZVXifs-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="Pt5pRZVXifs">
                        <div class="play-btn" data-video="Pt5pRZVXifs">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>

                <div class="patient-card">
                    <div class="testi_video_wrapper">
                        <img loading="lazy"
                            src="<?= base_url('assets/frontend/images/patients-speaks/hNFVxWw9zSo-SD.jpg') ?>"
                            alt="patients-speak" class="video-thumbnail" data-video="hNFVxWw9zSo">
                        <div class="play-btn" data-video="hNFVxWw9zSo">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="kids-service-section">
        <div class="container">
            <div class="kids-service-summary">
                <div class="kids-service-summary-icon">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>

                <div class="kids-service-summary-content">
                    <span class="section-kicker">Comfort-First Tongue Tie Care</span>
                    <h2 class="section-title mb-3">Laser tongue tie surgery can support feeding, speech clarity, and healthier oral development.</h2>
                    <p class="section-subtitle mb-0">
                        With laser release treatment, laughing gas support, trained staff, and years of experience, we
                        focus on making tongue tie care more precise, gentle, and reassuring for children and families.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<div id="videoModal" class="video-modal">
    <div class="video-modal-content">
        <span class="close-video">&times;</span>
        <iframe id="videoFrame" src="" frameborder="0" allowfullscreen></iframe>
    </div>
</div>

<?= $this->endSection() ?>

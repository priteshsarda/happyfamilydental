<?= $this->extend('frontend/layouts/main') ?>

<?php
$internalPageTitle = 'Family Dentistry';
$internalBreadcrumbs = [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'Services'],
    ['label' => 'Family Dentistry'],
];

$familyAspects = [
    [
        'image' => 'assets/frontend/images/speciality/family-dentistry/cleaning-scaling-generated.png',
        'alt' => 'Cleaning and scaling treatment for family dentistry patients',
        'title' => 'Cleaning and scaling',
        'description' => 'Professional cleaning removes plaque, tartar, and stains from the teeth and below the gum line.',
    ],
    [
        'image' => 'assets/frontend/images/speciality/family-dentistry/root-canal-generated.png',
        'alt' => 'Laser-assisted root canal treatment in family dentistry',
        'title' => 'Laser-Assisted Root Canal Treatment',
        'description' => 'Advanced, laser-assisted adult root canal care helps treat infection with minimal discomfort and smoother recovery.',
    ],
    [
        'image' => 'assets/frontend/images/speciality/family-dentistry/dental-implants-generated.png',
        'alt' => 'Dental implant treatment for family dentistry',
        'title' => 'Dental implants',
        'description' => 'Titanium implants provide a stable, natural-looking replacement option that restores both function and aesthetics.',
    ],
    [
        'image' => 'assets/frontend/images/speciality/family-dentistry/teeth-whitening-generated.png',
        'alt' => 'Teeth whitening service in family dentistry',
        'title' => 'Teeth whitening',
        'description' => 'Professional whitening brightens smiles with long-lasting results and a comfort-focused approach.',
    ],
    [
        'image' => 'assets/frontend/images/speciality/family-dentistry/full-mouth-rehab-generated.png',
        'alt' => 'Full mouth rehabilitation treatment for family dentistry',
        'title' => 'Full mouth rehabilitation',
        'description' => 'Comprehensive treatment planning helps rebuild worn, damaged, or missing teeth for better oral health and confidence.',
    ],
];

$importanceItems = [
    [
        'icon' => 'fa-shield-halved',
        'title' => 'Protects Teeth And Gums',
        'description' => 'Regular cleaning and timely treatment help reduce plaque buildup, gum disease, bad breath, and tooth decay.',
    ],
    [
        'icon' => 'fa-tooth',
        'title' => 'Restores Strength And Function',
        'description' => 'Root canals, implants, dentures, and rehabilitation help patients chew better, speak clearly, and smile with ease.',
    ],
    [
        'icon' => 'fa-face-smile',
        'title' => 'Improves Smile Confidence',
        'description' => 'Whitening and restorative care improve appearance while supporting lasting comfort and healthy oral function.',
    ],
];

$whySpecialItems = [
    [
        'icon' => 'fa-heart-pulse',
        'title' => 'Laser-Assisted Root Canal Treatment',
    ],
    [
        'icon' => 'fa-user-doctor',
        'title' => 'Treatment By Specialists Only',
    ],
    [
        'icon' => 'fa-syringe',
        'title' => 'Painless Injection Technique',
    ],
    [
        'icon' => 'fa-clipboard-list',
        'title' => 'Customized Treatment Plan',
    ],
    [
        'icon' => 'fa-star',
        'title' => 'India\'s Best Blanc-One Teeth Whitening',
    ],
    [
        'icon' => 'fa-code-branch',
        'title' => 'Multiple Branches For Easy Accessibility',
    ],
];

$familyTreatments = [
    [
        'icon' => 'fa-teeth',
        'title' => 'Cleaning And Scaling',
        'description' => 'Cleaning and scaling is a professional dental procedure that removes plaque, tartar, and stains from the teeth and below the gum line. Even with regular brushing and flossing, harmful deposits can build up over time, leading to gum disease, bad breath, and tooth decay.',
    ],
    [
        'icon' => 'fa-heart-pulse',
        'title' => 'Laser-Assisted Root Canal Treatment',
        'description' => 'Get safe and effective root canal treatment in adults. We offer advanced laser-assisted root canal treatment designed for faster healing, minimal discomfort, and a more comfortable recovery experience.',
    ],
    [
        'icon' => 'fa-screwdriver-wrench',
        'title' => 'Dental Implants',
        'description' => 'Dental implants are designed to restore both function and aesthetics. Using high-quality titanium implants that integrate naturally with the jawbone, we provide a permanent, stable, and natural-looking alternative to missing teeth.',
    ],
    [
        'icon' => 'fa-wand-magic-sparkles',
        'title' => 'Teeth Whitening',
        'description' => 'Looking for teeth whitening near you? Visit Happy Family Dental Clinic for expert care and long-lasting results. Suitable for all age groups, with a comfort-focused approach and no sensitivity.',
    ],
    [
        'icon' => 'fa-teeth-open',
        'title' => 'Full Mouth Rehabilitation',
        'description' => 'Struggling with damaged, missing, or worn teeth? Full mouth rehabilitation can completely transform oral health, function, and smile confidence with a personalized treatment plan.',
    ],
    [
        'icon' => 'fa-user-group',
        'title' => 'Full Dentures',
        'description' => 'Full dentures are used when all teeth in the upper or lower jaw are missing. They rest directly on the gums and are custom-fitted for maximum comfort.',
    ],
    [
        'icon' => 'fa-puzzle-piece',
        'title' => 'Partial Dentures',
        'description' => 'Partial dentures are suitable when some natural teeth remain. They are attached to a metal or flexible framework that anchors onto existing teeth and fills the gaps seamlessly.',
    ],
    [
        'icon' => 'fa-anchor-circle-check',
        'title' => 'Implant-Supported Dentures',
        'description' => 'These dentures are secured using dental implants placed in the jawbone. They offer superior stability, improved chewing ability, and help prevent bone loss over time.',
    ],
    [
        'icon' => 'fa-clock',
        'title' => 'Immediate Dentures',
        'description' => 'Placed immediately after tooth extraction, immediate dentures help patients maintain their smile while the gums heal.',
    ],
];

$serviceGalleryImages = [
    [
        'src' => 'assets/frontend/images/speciality/family-dentistry/Implant.jpeg',
        'alt' => 'Dental implant treatment for family dentistry patients',
        'title' => 'Dental Implants',
        'description' => 'Stable tooth replacement planned for better chewing, appearance, and long-term comfort.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/family-dentistry/teeth-whitening.jpeg',
        'alt' => 'Professional teeth whitening treatment result',
        'title' => 'Teeth Whitening',
        'description' => 'Comfort-focused whitening care designed to brighten smiles with natural-looking results.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/family-dentistry/full-mouth-rehabilitation.jpeg',
        'alt' => 'Full mouth rehabilitation dental treatment result',
        'title' => 'Full Mouth Rehabilitation',
        'description' => 'Personalized restoration planning for damaged, worn, or missing teeth.',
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

<main class="kids-service-page family-service-page">
    <section class="kids-service-hero">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Service</span>
                <h2 class="section-title mb-3">Family Dentistry</h2>
                <p class="section-subtitle">
                    Complete dental care focused on prevention, restoration, smile confidence, and long-term oral health.
                </p>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-12">
                    <div class="kids-service-copy">
                        <p class="kids-service-lead">
                            Family dentistry brings together preventive care, restorative treatment, and smile-enhancing
                            solutions for patients who want stronger teeth, healthier gums, and comfortable long-term care.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row align-items-start g-5 mt-1">
                <div class="col-12">
                    <div class="kids-service-special-group kids-service-special-group-kids">
                        <div class="section-heading text-center kids-service-special-heading">
                            <span class="section-kicker">Why We Are Special</span>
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
        'serviceGalleryTitle' => 'A closer look at family dental care.',
        'serviceGallerySubtitle' => 'Service images help patients understand restorative, whitening, and replacement care options before visiting.',
        'serviceGalleryImages' => $serviceGalleryImages,
    ]) ?>

    <section class="kids-service-hero pt-0 mt-3">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Service Highlights</span>
                <h2 class="section-title mb-3">Care designed for comfort, function, and confident smiles.</h2>
            </div>

            <div class="family-service-highlights-grid family-service-highlights-carousel owl-carousel mt-1">
                <?php foreach ($familyAspects as $aspect): ?>
                    <div class="item family-service-highlights-item">
                        <article class="family-service-highlight-card">
                            <div class="family-service-highlight-image">
                                <img src="<?= base_url($aspect['image']) ?>"
                                    alt="<?= esc($aspect['alt']) ?>">
                            </div>
                            <div class="family-service-highlight-content">
                                <h3><?= esc($aspect['title']) ?></h3>
                                <p><?= esc($aspect['description']) ?></p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="kids-service-section pt-0 family-importance-section">
        <div class="container">
            <div class="kids-service-panel">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <div class="kids-service-feature-media">
                            <img src="<?= base_url('assets/frontend/images/speciality/family-dentistry/family-dentistry-1.webp') ?>"
                                alt="Comfortable family dentistry treatment environment">
                            <div class="kids-service-feature-chip">
                                <i class="fa-solid fa-shield-heart"></i>
                                <span>Prevention, restoration, and smile support</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="section-heading text-start mb-0 kids-service-panel-heading">
                            <span class="section-kicker">Why It&rsquo;s Important</span>
                            <h2 class="section-title mb-3">Family dentistry helps protect oral health while restoring comfort, function, and appearance.</h2>
                            <p class="section-subtitle">
                                Routine cleanings, root canal care, implants, dentures, whitening, and rehabilitation
                                work together to treat current issues and prevent bigger dental problems later.
                            </p>
                        </div>

                        <p class="kids-service-panel-copy">
                            When care is planned early and delivered consistently, patients can reduce discomfort,
                            preserve natural teeth where possible, and rebuild healthier smiles with more confidence.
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

    <section class="kids-service-section kids-service-section-soft">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Treatments We Offer</span>
                <h2 class="section-title mb-3">Preventive, restorative, and replacement options designed for everyday comfort and long-term health.</h2>
                <p class="section-subtitle">
                    From cleaning and whitening to implants, dentures, and full mouth rehabilitation, each treatment is
                    focused on stronger function, better oral health, and a more confident smile.
                </p>
            </div>

            <div class="row g-4 family-treatment-grid">
                <?php foreach ($familyTreatments as $treatment): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="kids-service-treatment-card">
                            <div class="kids-service-treatment-icon">
                                <i class="fa-solid <?= esc($treatment['icon']) ?>"></i>
                            </div>
                            <h3><?= esc($treatment['title']) ?></h3>
                            <p><?= esc($treatment['description']) ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="kids-service-section">
        <div class="container">
            <div class="kids-service-summary">
                <div class="kids-service-summary-icon">
                    <i class="fa-solid fa-house-medical"></i>
                </div>

                <div class="kids-service-summary-content">
                    <span class="section-kicker">Healthy Smiles Need Ongoing Care</span>
                    <h2 class="section-title mb-3">Family dentistry supports healthier teeth, stronger function, and lasting smile confidence.</h2>
                    <p class="section-subtitle mb-0">
                        Professional cleaning, restorative treatment, implants, dentures, whitening, and full mouth
                        rehabilitation help patients protect oral health, replace missing teeth, and enjoy more comfort in daily life.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?= $this->endSection() ?>

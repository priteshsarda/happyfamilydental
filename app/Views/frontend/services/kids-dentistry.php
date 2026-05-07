<?= $this->extend('frontend/layouts/main') ?>

<?php
$internalPageTitle = 'Kids Dentistry (Pediatric Dentistry)';
$internalBreadcrumbs = [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'Services'],
    ['label' => 'Kids Dentistry'],
];

$kidsAspects = [
    [
        'icon' => 'fa-calendar-check',
        'title' => 'Early dental checkups',
        'description' => 'From age 1, early dental visits help monitor oral health and build comfort with routine care.',
    ],
    [
        'icon' => 'fa-shield-heart',
        'title' => 'Preventive care',
        'description' => 'Fluoride and sealants help strengthen teeth and protect children from cavities.',
    ],
    [
        'icon' => 'fa-comments',
        'title' => 'Habit counseling',
        'description' => 'Guidance for thumb sucking, mouth breathing, and other habits that can affect oral development.',
    ],
    [
        'icon' => 'fa-chart-line',
        'title' => 'Growth & development monitoring',
        'description' => 'Regular checkups help monitor jaw growth, tooth eruption, and overall dental development.',
    ],
    [
        'icon' => 'fa-face-smile',
        'title' => 'Behavior management',
        'description' => 'A child-friendly approach helps children feel safe, comfortable, and more confident during treatment.',
    ],
];

$importanceItems = [
    [
        'icon' => 'fa-shield-halved',
        'title' => 'Prevents Future Dental Problems',
        'description' => 'Early diagnosis and preventive care help reduce the risk of more serious dental issues later.',
    ],
    [
        'icon' => 'fa-tooth',
        'title' => 'Builds Positive Dental Habits Early',
        'description' => 'Early visits help children become comfortable with brushing, checkups, and lifelong dental care.',
    ],
    [
        'icon' => 'fa-teeth-open',
        'title' => 'Ensures Proper Jaw And Tooth Development',
        'description' => 'Monitoring growth supports healthy jaw development and helps teeth come in the right position.',
    ],
];

$kidsTreatments = [
    [
        'image' => 'assets/frontend/images/speciality/kids-dentist/root-canal-treatment-kids-generated.png',
        'imageAlt' => 'Root canal treatment for kids at Happy Family Dental Clinic',
        'title' => 'Root Canal Treatment In Kids',
        'description' => 'Kids\' root canal treatment is a reliable, child-friendly procedure that protects your child\'s oral health and development. Early treatment ensures comfort, prevents complications, and keeps your child\'s smile healthy.',
    ],
    [
        'image' => 'assets/frontend/images/speciality/kids-dentist/extraction-space-maintainer-generated.png',
        'imageAlt' => 'Extraction and space maintainer treatment for children',
        'title' => 'Extraction And Space Maintainer',
        'description' => 'A space maintainer is a custom-made dental appliance used in children to hold the space left after a baby tooth is lost early. It helps the permanent tooth erupt in the correct position and prevents future alignment problems.',
    ],
    [
        'image' => 'assets/frontend/images/speciality/kids-dentist/fluoride-treatment-generated.png',
        'imageAlt' => 'Fluoride treatment for kids dental protection',
        'title' => 'Fluoride Treatment',
        'description' => 'Fluoride treatment is a safe and effective way to prevent cavities and strengthen teeth in kids and adults. It offers quick, painless dental care for long-lasting oral health.',
    ],
    [
        'image' => 'assets/frontend/images/speciality/kids-dentist/fillings-sdf-generated.png',
        'imageAlt' => 'Fillings and silver diamine fluoride treatment for children',
        'title' => 'Fillings And SDF',
        'description' => 'Dental fillings and SDF treatment offer effective solutions for cavity treatment and prevention. They help restore damaged teeth or stop decay painlessly with advanced dental care options.',
    ],
];

$whySpecialItems = [
    [
        'icon' => 'fa-award',
        'title' => '15+ Years Of Experience',
        'description' => 'Experienced child dental care backed by years of treating infants, children, and growing smiles with confidence.',
    ],
    [
        'icon' => 'fa-hospital',
        'title' => 'Child-Friendly Dental Setup',
        'description' => 'A warm and welcoming dental environment designed to help children feel safe, calm, and comfortable.',
    ],
    [
        'icon' => 'fa-syringe',
        'title' => 'Painless Injection Approach',
        'description' => 'Gentle treatment methods are planned to reduce fear, discomfort, and anxiety during dental procedures.',
    ],
    [
        'icon' => 'fa-face-laugh-beam',
        'title' => 'Laughing Gas Support',
        'description' => 'Nitrous oxide support helps children stay relaxed and cooperative during selected treatments.',
    ],
    [
        'icon' => 'fa-puzzle-piece',
        'title' => 'Play Area For Kids',
        'description' => 'A playful space helps make dental visits feel friendlier and more enjoyable for young patients.',
    ],
    [
        'icon' => 'fa-bed-pulse',
        'title' => 'General Anaesthesia Support',
        'description' => 'Advanced treatment planning is available when children need more controlled, comfortable care.',
    ],
    [
        'icon' => 'fa-heart-circle-check',
        'title' => 'Special Child Care',
        'description' => 'Thoughtful care is available for special children who need extra patience, planning, and attention.',
    ],
];

$serviceGalleryImages = [
    [
        'src' => 'assets/frontend/images/speciality/kids-dentist/root-canal-cap.jpeg',
        'alt' => 'Pediatric root canal treatment setup for kids',
        'title' => 'Kids Root Canal Care',
        'description' => 'Gentle restorative care designed to protect baby teeth and keep children comfortable.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/kids-dentist/root-canal-cap-1.jpeg',
        'alt' => 'Dental cap treatment for a child patient',
        'title' => 'Caps For Baby Teeth',
        'description' => 'Tooth-saving treatment options that restore strength, function, and confidence.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/kids-dentist/teeth-cleaning%20.jpeg',
        'alt' => 'Teeth cleaning and preventive dental care for kids',
        'title' => 'Cleaning And Prevention',
        'description' => 'Preventive visits help children build healthy habits and reduce cavity risk early.',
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
                <h2 class="section-title mb-3">Kids Dentistry (Pediatric Dentistry)</h2>
                <p class="section-subtitle">
                    Focuses on oral health care for infants, children, and adolescents.
                </p>
            </div>

            <div class="kids-service-doctor-panel">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <div class="kids-service-doctor-image">
                            <img src="<?= base_url('assets/frontend/images/about/dr-pranil-sir.png') ?>"
                                alt="Dr. Pranil Survashe">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="kids-service-doctor-copy">
                            <span class="kids-service-doctor-label">Meet Our Specialist</span>
                            <h3 class="kids-service-doctor-name">Dr. Pranil Survashe (MDS)</h3>
                            <p class="kids-service-doctor-role">Pedodontist | Certified laser Tongue-Tie Surgeon</p>
                            <div class="kids-service-doctor-badges">
                                <span>ACLS</span>
                                <span>BLS</span>
                                <span>PGDEMS</span>
                            </div>
                            <p class="kids-service-doctor-bio">
                                Dr. Pranil Survashe is a highly skilled Pediatric Dentist and Tongue-Tie Surgeon with over 15 years of clinical experience in treating infants, children, and adolescents.
                            </p>
                            <div class="kids-service-doctor-highlights">
                                <article class="kids-service-doctor-highlight">
                                    <strong>15+ Years</strong>
                                    <span>Hands-on pediatric dental experience</span>
                                </article>
                                <article class="kids-service-doctor-highlight">
                                    <strong>Child-Focused Care</strong>
                                    <span>Gentle treatment for infants, children, and teens</span>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kids-service-special-group kids-service-special-group-kids">
                <div class="section-heading text-center kids-service-special-heading">
                    <span class="section-kicker">Why We Special</span>
                    <h2 class="section-title mb-3">Designed to make children feel safe, comfortable, and cared for.</h2>
                    <p class="section-subtitle">
                        From a child-friendly setup to gentle treatment methods, every detail is planned to support a happier dental experience.
                    </p>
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
    </section>

    <?= view('frontend/includes/service-gallery', [
        'serviceGalleryKicker' => 'Treatment Gallery',
        'serviceGalleryTitle' => 'A closer look at gentle kids dental care.',
        'serviceGallerySubtitle' => 'Real service visuals help parents understand the kind of comfortable, child-focused treatment available for young smiles.',
        'serviceGalleryImages' => $serviceGalleryImages,
    ]) ?>

    <section class="kids-service-hero pt-0 mt-3">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Service Highlights</span>
                <h2 class="section-title mb-3">Care designed for comfort, function, and confident smiles.</h2>
            </div>

            <div class="row align-items-center g-5 mt-1">
                <div class="col-lg-6">
                    <div class="kids-service-copy">

                        <div class="kids-service-aspects">
                            <?php foreach ($kidsAspects as $aspect): ?>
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
                            <img src="<?= base_url('assets/frontend/images/speciality/kids-dentist/kids-about-us.jpeg') ?>"
                                alt="Child-friendly kids dentistry at Happy Family Dental Clinic">
                        </div>

                        <div class="kids-service-visual-note">
                            <img src="<?= base_url('assets/frontend/images/speciality/kids-.png') ?>"
                                alt="Kids Dentistry badge">
                            <div>
                                <strong>Happy visits, healthier smiles</strong>
                                <span>Comfort-first dental care built around prevention, trust, and healthy growth.</span>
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
                            <img src="<?= base_url('assets/frontend/images/speciality/kids-dentist/kids-section.jpeg') ?>"
                                alt="Comfortable pediatric dental care environment">
                            <div class="kids-service-feature-chip">
                                <i class="fa-solid fa-heart-pulse"></i>
                                <span>Prevention first, comfort always</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="section-heading text-start mb-0 kids-service-panel-heading">
                            <span class="section-kicker">Why It&rsquo;s Important</span>
                            <h2 class="section-title mb-3">Early care protects both the present smile and future development.</h2>
                            <p class="section-subtitle">
                                Pediatric dental care helps prevent future dental problems, builds positive dental
                                habits early, and supports proper jaw and tooth development.
                            </p>
                        </div>

                        <p class="kids-service-panel-copy">
                            Timely pediatric treatment keeps children more comfortable, reduces the risk of
                            complications, and supports healthy oral development as they grow.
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
                <h2 class="section-title mb-3">Child-friendly solutions for treatment, prevention, and healthy development.</h2>
                <p class="section-subtitle">
                    From restorative procedures to preventive care, each treatment is designed to protect your child's
                    oral health in a safe and gentle way.
                </p>
            </div>

            <div class="row g-4 mt-1 family-service-highlights-grid">
                <?php foreach ($kidsTreatments as $treatment): ?>
                    <div class="col-sm-6 col-lg-3">
                        <article class="family-service-highlight-card kids-treatment-highlight-card">
                            <?php if (!empty($treatment['image'])): ?>
                                <div class="family-service-highlight-image kids-treatment-highlight-image">
                                    <img src="<?= base_url($treatment['image']) ?>"
                                        alt="<?= esc($treatment['imageAlt'] ?? $treatment['title']) ?>">
                                </div>
                            <?php endif; ?>
                            <div class="family-service-highlight-content kids-treatment-highlight-content">
                                <h3><?= esc($treatment['title']) ?></h3>
                                <p><?= esc($treatment['description']) ?></p>
                            </div>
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
                    <i class="fa-solid fa-child-reaching"></i>
                </div>

                <div class="kids-service-summary-content">
                    <span class="section-kicker">Healthy Smiles Start Early</span>
                    <h2 class="section-title mb-3">Pediatric dental care helps children grow with healthier, stronger smiles.</h2>
                    <p class="section-subtitle mb-0">
                        Early dental checkups, preventive care, and timely treatment help prevent future dental
                        problems, build positive habits early, and support proper jaw and tooth development.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?= $this->endSection() ?>

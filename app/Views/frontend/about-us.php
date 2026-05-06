<?= $this->extend('frontend/layouts/main') ?>

<?php
$internalPageTitle = 'About Us';
$internalBreadcrumbs = [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'About Us'],
];

$doctorExpertise = [
    [
        'title' => 'Implantology & Cosmetic Dentistry',
        'description' => 'Modern restorative and aesthetic treatment planning designed for long-term confidence and function.',
    ],
    [
        'title' => 'Smile Designing',
        'description' => 'Natural-looking smile enhancements shaped around facial harmony, comfort, and oral health.',
    ],
    [
        'title' => 'Full Mouth Rehabilitation',
        'description' => 'Comprehensive care focused on rebuilding function, strength, and everyday ease.',
    ],
    [
        'title' => 'Advanced Root Canal Care',
        'description' => 'Precise treatment delivered with a gentle, patient-first approach and clear communication.',
    ],
];

$coreValues = [
    [
        'icon' => 'fa-heart-pulse',
        'title' => 'Patient-Centered Care',
        'description' => 'Every treatment is planned around comfort, trust, and the individual needs of each patient.',
    ],
    [
        'icon' => 'fa-award',
        'title' => 'Excellence in Service',
        'description' => 'We stay committed to quality, detail, and consistently high clinical standards.',
    ],
    [
        'icon' => 'fa-people-roof',
        'title' => 'Family Approach',
        'description' => 'From children to adults, we create a welcoming dental experience for every member of the family.',
    ],
    [
        'icon' => 'fa-laptop-medical',
        'title' => 'Modern Dentistry',
        'description' => 'Updated tools and current treatment methods help us deliver efficient, comfortable care.',
    ],
];

$galleryImages = [
    [
        'src' => 'assets/frontend/images/clinic/clinic-1.webp',
        'alt' => 'Reception and consultation area at Happy Family Dental Clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-3.jpeg',
        'alt' => 'Interior clinic image at Happy Family Dental Clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-4.jpeg',
        'alt' => 'Modern dental care setup at the clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-5.jpeg',
        'alt' => 'Dental treatment environment at Happy Family Dental Clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-6.jpeg',
        'alt' => 'Clinic treatment room at Happy Family Dental Clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-7.jpeg',
        'alt' => 'Modern dental equipment at Happy Family Dental Clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-8.jpeg',
        'alt' => 'Clean dental clinic interior at Happy Family Dental Clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-9.jpeg',
        'alt' => 'Comfortable clinic space at Happy Family Dental Clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-10.jpeg',
        'alt' => 'Dental care setup at Happy Family Dental Clinic',
    ],
    [
        'src' => 'assets/frontend/images/clinic/clinic-11.jpeg',
        'alt' => 'Inside Happy Family Dental Clinic',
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

<main class="about-page">
    <section class="about-hero">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Who We Are</span>
                <h2 class="section-title mb-3">About Happy Family Dental</h2>
            </div>

            <div class="row align-items-center g-5 mt-1">
                <div class="col-lg-6">
                    <div class="about-hero-copy">
                        <p class="about-hero-lead">
                            We focus on creating a positive dental experience for children, adults, and families with
                            care that feels professional, calm, and clearly guided at every step.
                        </p>

                        <div class="about-hero-points">
                            <span><i class="fa-solid fa-heart-pulse"></i> Gentle and reassuring patient care</span>
                            <span><i class="fa-solid fa-user-doctor"></i> Specialist-led treatment planning</span>
                            <span><i class="fa-solid fa-tooth"></i> Dental support for every age group</span>
                            <span><i class="fa-solid fa-shield-heart"></i> Comfort, trust, and long-term care</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="about-hero-visual-wrap">
                        <div class="about-hero-visual-single">
                            <img src="<?= base_url('assets/frontend/images/clinic/clinic-1.webp') ?>"
                                alt="Inside Happy Family Dental Clinic">
                        </div>
                        <div class="about-hero-visual-badge">
                            <strong>Welcoming Clinic Environment</strong>
                            <p>Clean spaces, modern setup, and a family-friendly atmosphere designed for comfortable visits.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="about-panel about-doctor-panel">
                <div class="section-heading text-center about-doctor-heading">
                    <h2 class="section-title mb-3">Meet The Doctor</h2>
                    <p class="section-subtitle">
                        Skilled care guided by clarity, compassion, and clinical precision.
                    </p>
                </div>

                <div class="row align-items-center g-5 about-doctor-layout">
                    <div class="col-lg-5">
                        <div class="about-doctor-portrait">
                            <img src="<?= base_url('assets/frontend/images/about/pranil-sir.jpeg') ?>"
                                alt="Dr. Pranil Survashe">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="about-doctor-copy-wrap">
                            <span class="about-doctor-label">About Dr. Pranil Survashe</span>
                            <h3 class="about-doctor-name">Dr. Pranil Survashe (MDS )</h3>
                            <span>Pedodontist | Certified laser Tongue-Tie Surgeon</span>
                            <p class="about-copy">
                                Dr. Pranil Survashe is a highly skilled Pediatric Dentist and Tongue-Tie Surgeon with over 15 years of clinical experience in treating infants, children, and adolescents.
                            </p>

                            <p class="about-copy">
                                He completed his Master of Dental Surgery (MDS) in Pediatric Dentistry, specializing in child-friendly and preventive dental care.
                            </p>
                            <p class="about-copy">With a strong focus on safety and emergency preparedness, he has also earned a Postgraduate Diploma in Emergency Medical Services (PGDEMS).
                                Dr. Survashe is certified in Advanced Cardiovascular Life Support (ACLS) and Basic Life Support (BLS), ensuring the highest standards of patient care during all procedures.</p>
                            <p class="about-copy">
                                He is known for his gentle approach, making dental visits comfortable and stress-free for children, while also providing advanced treatments such as tongue-tie correction with precision and care. </p>
                        </div>
                    </div>
                </div>

                <div class="about-doctor-expertise-row">
                    <div class="row g-4">
                        <?php foreach ($doctorExpertise as $expertise): ?>
                            <div class="col-md-6 col-xl-3">
                                <article class="about-info-card">
                                    <strong><?= esc($expertise['title']) ?></strong>
                                    <span><?= esc($expertise['description']) ?></span>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section about-section-soft">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Our Mission & Vision</span>
                <h2 class="section-title mb-3">A practice built around trust, comfort, and long-term oral health.</h2>
                <p class="section-subtitle">
                    Our purpose goes beyond treatment. We aim to make every patient experience more reassuring,
                    informed, and confidence-building.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <article class="about-mv-card">
                        <div class="about-mv-icon">
                            <i class="fa-solid fa-bullseye"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <p>
                            To provide exceptional dental care that combines clinical excellence with compassionate
                            service, helping patients of every age enjoy healthier smiles with comfort and confidence.
                        </p>
                    </article>
                </div>

                <div class="col-lg-6">
                    <article class="about-mv-card about-mv-card-vision">
                        <div class="about-mv-icon">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p>
                            To be a trusted destination for family dental care by offering modern treatment,
                            patient education, and a consistently positive experience at every visit.
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Our Core Values</span>
                <h2 class="section-title mb-3">The values that shape every patient interaction and treatment decision.</h2>
                <p class="section-subtitle">
                    These principles guide the clinic's personality: warm, professional, modern, and focused on
                    long-term patient trust.
                </p>
            </div>

            <div class="about-values-layout">
                <div class="about-values-feature">
                    <img src="<?= base_url('assets/frontend/images/dental-care/dental-care-2.jpg') ?>"
                        alt="Comfort-focused dental care at Happy Family Dental Clinic">
                    <div class="about-values-overlay">
                        <h3>Care that feels calm, modern, and family-friendly.</h3>
                        <p>
                            We believe great dentistry should feel transparent, welcoming, and supportive from the
                            first conversation to follow-up care.
                        </p>
                    </div>
                </div>

                <div class="about-values-grid">
                    <?php foreach ($coreValues as $value): ?>
                        <article class="about-value-card">
                            <div class="about-value-icon">
                                <i class="fa-solid <?= esc($value['icon']) ?>"></i>
                            </div>
                            <h3><?= esc($value['title']) ?></h3>
                            <p><?= esc($value['description']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section about-gallery-section">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Clinic Images Slider Gallery</span>
                <h2 class="section-title mb-3">A quick look inside Happy Family Dental Clinic.</h2>
                <p class="section-subtitle">
                    Explore sample clinic and treatment images that reflect the welcoming environment and modern setup
                    of the practice.
                </p>
            </div>

            <div class="owl-carousel clinic-carousel about-gallery-carousel about-gallery-lightbox">
                <?php foreach ($galleryImages as $galleryImage): ?>
                    <div class="item">
                        <article class="about-gallery-card">
                            <a href="<?= esc(base_url($galleryImage['src'])) ?>" class="about-gallery-link"
                                aria-label="Open clinic image">
                                <img src="<?= esc(base_url($galleryImage['src'])) ?>"
                                    alt="<?= esc($galleryImage['alt']) ?>" loading="lazy">
                            </a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?= $this->endSection() ?>

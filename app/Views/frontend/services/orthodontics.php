<?= $this->extend('frontend/layouts/main') ?>

<?php
$internalPageTitle = 'Orthodontics (Braces & Teeth Alignment)';
$internalBreadcrumbs = [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'Services'],
    ['label' => 'Orthodontics'],
];

$orthodonticAspects = [
    [
        'icon' => 'fa-teeth',
        'title' => 'Teeth alignment correction',
        'description' => 'Orthodontic care helps correct crooked, crowded, and unevenly spaced teeth for a healthier smile.',
    ],
    [
        'icon' => 'fa-arrows-left-right-to-line',
        'title' => 'Bite improvement',
        'description' => 'Treatment helps manage overbite, underbite, and crossbite problems that affect daily function.',
    ],
    [
        'icon' => 'fa-face-smile',
        'title' => 'Smile enhancement',
        'description' => 'Better alignment can improve smile appearance and support stronger confidence over time.',
    ],
    [
        'icon' => 'fa-comment-medical',
        'title' => 'Speech and chewing support',
        'description' => 'Proper tooth and jaw alignment can make chewing easier and support clearer speech.',
    ],
    [
        'icon' => 'fa-shield-heart',
        'title' => 'Better oral hygiene',
        'description' => 'Straighter teeth are often easier to clean, helping reduce plaque buildup and oral health risks.',
    ],
];

$importanceItems = [
    [
        'icon' => 'fa-tooth',
        'title' => 'Improves Oral Function',
        'description' => 'Correcting misaligned teeth and bite problems can help with chewing, speaking, and everyday comfort.',
    ],
    [
        'icon' => 'fa-shield-halved',
        'title' => 'Supports Cleaner, Healthier Teeth',
        'description' => 'Well-aligned teeth are easier to brush and floss, helping improve oral hygiene and reduce future dental issues.',
    ],
    [
        'icon' => 'fa-face-smile',
        'title' => 'Boosts Smile Confidence',
        'description' => 'Orthodontic treatment improves the appearance of the smile while supporting healthier long-term alignment.',
    ],
];

$orthodonticProblems = [
    [
        'icon' => 'fa-grip-lines',
        'title' => 'Crooked Or Crowded Teeth',
        'description' => 'Orthodontic treatment helps create better alignment when teeth overlap, twist, or do not have enough space.',
    ],
    [
        'icon' => 'fa-left-right',
        'title' => 'Gaps Between Teeth',
        'description' => 'Spacing issues can be corrected to improve smile balance, function, and the way the teeth meet together.',
    ],
    [
        'icon' => 'fa-arrows-up-down-left-right',
        'title' => 'Overbite, Underbite, Or Crossbite',
        'description' => 'Bite correction helps address jaw and tooth positions that can affect chewing, speech, and comfort.',
    ],
    [
        'icon' => 'fa-arrow-right-to-bracket',
        'title' => 'Protruding Teeth',
        'description' => 'Forward-positioned teeth can be guided into better alignment to support protection, function, and appearance.',
    ],
    [
        'icon' => 'fa-diagram-project',
        'title' => 'Jaw Alignment Issues',
        'description' => 'Orthodontics helps evaluate and improve jaw irregularities that may affect bite balance and oral function.',
    ],
];

$serviceGalleryImages = [
    [
        'src' => 'assets/frontend/images/speciality/orthodontics/orthodontics-1.jpeg',
        'alt' => 'Orthodontic consultation and braces planning at Happy Family Dental Clinic',
        'title' => 'Orthodontic Consultation',
        'description' => 'Treatment planning starts with a careful look at tooth position, bite balance, and smile goals.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/orthodontics/orthodontics-2.jpeg',
        'alt' => 'Braces and teeth alignment treatment in progress',
        'title' => 'Braces And Alignment Care',
        'description' => 'Orthodontic treatment helps guide teeth into healthier positions with steady, controlled movement.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/orthodontics/orthodontics-3.jpeg',
        'alt' => 'Orthodontic care focused on bite correction and smile improvement',
        'title' => 'Bite Correction Support',
        'description' => 'Care is designed to improve function, chewing comfort, and the way teeth meet together.',
    ],
    [
        'src' => 'assets/frontend/images/speciality/orthodontics/orthodontics-4.jpeg',
        'alt' => 'Smile alignment treatment and follow-up orthodontic care',
        'title' => 'Healthier Smile Progress',
        'description' => 'Regular follow-up visits help keep treatment on track toward better alignment and confidence.',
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
                <h2 class="section-title mb-3">Orthodontics (Braces & Teeth Alignment)</h2>
                <p class="section-subtitle">
                    Specialized dental care focused on diagnosing, preventing, and correcting misaligned teeth and jaw irregularities.
                </p>
            </div>

            <div class="row align-items-center g-5 mt-1">
                <div class="col-lg-6">
                    <div class="kids-service-copy">
                        <p class="kids-service-lead">
                            Orthodontics helps improve not only the appearance of your smile, but also your overall oral
                            health and function by guiding teeth and jaws into better alignment.
                        </p>

                        <div class="kids-service-aspects">
                            <?php foreach ($orthodonticAspects as $aspect): ?>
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
                            <img src="<?= base_url('assets/frontend/images/speciality/orthodontics/hero-visual.png') ?>"
                                alt="Orthodontic care and teeth alignment consultation at Happy Family Dental Clinic">
                        </div>

                        <div class="kids-service-visual-note">
                            <img src="<?= base_url('assets/frontend/images/speciality/ortho-.png') ?>"
                                alt="Orthodontics badge">
                            <div>
                                <strong>Aligned smiles, healthier function</strong>
                                <span>Orthodontic care helps improve bite balance, smile appearance, and long-term dental health.</span>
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
                            <img src="<?= base_url('assets/frontend/images/speciality/orthodontics/why-important.png') ?>"
                                alt="Orthodontic treatment planning environment">
                            <div class="kids-service-feature-chip">
                                <i class="fa-solid fa-teeth"></i>
                                <span>Better alignment, better daily comfort</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="section-heading text-start mb-0 kids-service-panel-heading">
                            <span class="section-kicker">Why It&rsquo;s Important</span>
                            <h2 class="section-title mb-3">Orthodontic care improves smile appearance while supporting healthier oral function.</h2>
                            <p class="section-subtitle">
                                Misaligned teeth and jaw issues can affect chewing, speech, oral hygiene, and
                                confidence if left untreated. Timely orthodontic care helps guide teeth into healthier positions.
                            </p>
                        </div>

                        <p class="kids-service-panel-copy">
                            By correcting alignment problems early or at the right stage, orthodontics can improve bite
                            balance, make cleaning easier, and support more comfortable long-term oral health.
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
                <span class="section-kicker">What Problems Orthodontics Treats</span>
                <h2 class="section-title mb-3">Care designed to correct common teeth and jaw alignment issues.</h2>
                <p class="section-subtitle">
                    Orthodontic treatment is often recommended when alignment problems affect appearance, oral hygiene,
                    chewing comfort, bite balance, or speech.
                </p>
            </div>

            <div class="row g-4">
                <?php foreach ($orthodonticProblems as $problem): ?>
                    <div class="col-lg-6">
                        <article class="kids-service-treatment-card">
                            <div class="kids-service-treatment-icon">
                                <i class="fa-solid <?= esc($problem['icon']) ?>"></i>
                            </div>
                            <h3><?= esc($problem['title']) ?></h3>
                            <p><?= esc($problem['description']) ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?= view('frontend/includes/service-gallery', [
        'serviceGalleryKicker' => 'Treatment Gallery',
        'serviceGalleryTitle' => 'A closer look at orthodontic care.',
        'serviceGallerySubtitle' => 'These treatment visuals reflect the careful planning, bite correction, and smile alignment support offered throughout orthodontic care.',
        'serviceGalleryImages' => $serviceGalleryImages,
    ]) ?>

    <section class="kids-service-section">
        <div class="container">
            <div class="kids-service-summary">
                <div class="kids-service-summary-icon">
                    <i class="fa-solid fa-teeth"></i>
                </div>

                <div class="kids-service-summary-content">
                    <span class="section-kicker">Healthier Alignment, Better Confidence</span>
                    <h2 class="section-title mb-3">Orthodontics helps create a straighter smile, improved bite function, and better oral health support.</h2>
                    <p class="section-subtitle mb-0">
                        From crooked or crowded teeth to spacing, bite problems, protruding teeth, and jaw alignment
                        issues, orthodontic treatment can improve how your smile looks, feels, and functions every day.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?= $this->endSection() ?>

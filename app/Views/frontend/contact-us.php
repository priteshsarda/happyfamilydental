<?= $this->extend('frontend/layouts/main') ?>

<?php
$internalPageTitle = 'Contact Us';
$internalBreadcrumbs = [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => 'Contact Us'],
];

$contactSuccess = session()->getFlashdata('contact_success');
$contactError = session()->getFlashdata('contact_error');
$contactOldInput = session()->getFlashdata('_ci_old_input') ?? [];

$buildAppointmentWhatsappLink = static function (string $phoneNumber, string $locationName): string {
    return 'https://wa.me/' . $phoneNumber . '?text=' . rawurlencode(
        "Hello, I would like to book an appointment at the {$locationName} clinic."
    );
};

$primaryPhoneDisplay = '+91 8600100430';
$primaryPhoneLink = 'tel:+918600100430';
$primaryWhatsappLink = 'https://wa.me/918600100430';

$contactPoints = [
    'Appointments for kids and adults',
    'Directions to the nearest clinic',
    'Friendly support before your visit',
];

$contactHighlights = [
    [
        'icon' => 'fa-phone-volume',
        'title' => 'Call Our Team',
        'value' => $primaryPhoneDisplay,
        'description' => 'Talk directly for appointments, timings, and treatment questions.',
    ],
    [
        'icon' => 'fa-location-dot',
        'title' => '3 Pune Locations',
        'value' => 'Kharadi, Hadapsar, Keshav Nagar',
        'description' => 'Choose the nearest branch and open directions in one click.',
    ],
    [
        'icon' => 'fa-clock',
        'title' => 'Clinic Hours',
        'value' => 'Mon - Sat, 09:00 AM - 08:00 PM',
        'description' => 'Sunday visits are available by appointment.',
    ],
];

$clinicLocations = [
    [
        'card_class' => 'location-spotlight-card--blue',
        'location_name' => 'Kharadi',
        'badge' => 'Fountain Road, Kharadi',
        'subtitle' => 'Children Dentist, Orthodontics & Tongue Tie Care',
        'address' => 'Gate Number 4, Clover Galleria 02, Fountain Road, near Forest Society, EON Free Zone, Kharadi, Pune, Maharashtra 411014',
        'phone_display' => '+91 8600100430',
        'phone_link' => 'tel:+918600100430',
        'whatsapp_link' => $buildAppointmentWhatsappLink('918600100430', 'Kharadi'),
        'map_link' => 'https://www.google.com/maps/search/?api=1&query=Happy+Kid+Dental+Clinic+Children+Dentist+Orthodontics+Tongue+Tie+Center+Kharadi+Pune',
        'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d50898.100781314795!2d73.91308564506119!3d18.527818718367477!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c34ca07efdd1%3A0xe062e822a5e20784!2sHappy%20Kid%20Dental%20Clinic%20%7C%20Children%20Dentist%20%7C%20Orthodontics%20%26%20Tongue%20Tie%20Center!5e0!3m2!1sen!2sin!4v1776358331643!5m2!1sen!2sin',
        'meta_service' => 'Best suited for pediatric, orthodontic, and tongue tie visits',
    ],
    [
        'card_class' => 'location-spotlight-card--rose',
        'location_name' => 'Hadapsar',
        'badge' => 'Hadapsar',
        'subtitle' => 'Children Dentist, Braces & Tongue Tie Specialist',
        'address' => 'City Center, near Vaibhav Complex, Laxmi Vihar, Hadapsar, Pune, Maharashtra 411028',
        'phone_display' => '+91 8600001623',
        'phone_link' => 'tel:+918600001623',
        'whatsapp_link' => $buildAppointmentWhatsappLink('918600001623', 'Hadapsar'),
        'map_link' => 'https://www.google.com/maps/search/?api=1&query=Happy+Kid+Dental+Clinic+Hadapsar+Pune',
        'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d236.47455124216705!2d73.92972506582741!3d18.502094110765682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c17c1af079ef%3A0xac31b5942c5c0515!2sHappy%20Kid%20Dental%20Clinic%20%7C%20Children%20Dentist%20%7C%20Braces%20%7C%20Tongue%20Tie%20Specialist%20%7C%20Best%20Kids%20Dentist%20In%20Hadapsar!5e0!3m2!1sen!2sin!4v1776358392137!5m2!1sen!2sin',
        'meta_service' => 'Ideal for kids dental care, braces, and tongue tie treatment',
    ],
    [
        'card_class' => 'location-spotlight-card--mint',
        'location_name' => 'Keshav Nagar',
        'badge' => 'Keshav Nagar, Mundhwa',
        'subtitle' => 'Family Dental Care for Kids and Adults',
        'address' => 'Shop No. 4, GODREJ REJUVE, Ground Floor, near Renuka Mata Mandir, Keshav Nagar, Pune, Maharashtra 411036',
        'phone_display' => '+91 9766662531',
        'phone_link' => 'tel:+919766662531',
        'whatsapp_link' => $buildAppointmentWhatsappLink('919766662531', 'Keshav Nagar'),
        'map_link' => 'https://www.google.com/maps/search/?api=1&query=Happy+Kid+and+Family+Dental+Clinic+Keshav+Nagar+Pune',
        'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15131.056255640633!2d73.92705188904254!3d18.5395610487743!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c371ee8c3e71%3A0x2566c7fb24fb98b2!2sHappy%20Kid%20%26%20Family%20Dental%20Clinic!5e0!3m2!1sen!2sin!4v1776358553880!5m2!1sen!2sin',
        'meta_service' => 'A family-friendly clinic for both children and adults',
    ],
];

$clinicHours = [
    [
        'icon' => 'fa-calendar-days',
        'label' => 'Monday - Saturday',
        'time' => '09:00 AM - 08:00 PM',
        'description' => 'Routine appointments, kids care, family dentistry, braces, and follow-up visits.',
    ],
    [
        'icon' => 'fa-bell-concierge',
        'label' => 'Sunday',
        'time' => 'By Appointment Only',
        'description' => 'Reach out first and our team will guide you on availability and urgent concerns.',
    ],
];

$contactTags = [
    'Appointments & scheduling',
    'Treatment guidance',
    'Directions & timings',
    'First-visit questions',
];
?>

<?= $this->section('banner') ?>
<?= view('frontend/includes/internal-page-banner', [
    'internalPageTitle' => $internalPageTitle,
    'internalBreadcrumbs' => $internalBreadcrumbs,
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<main class="contact-page">
    <section class="contact-page-hero">
        <div class="container">
            <div class="contact-page-shell">
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-7">
                        <div class="contact-page-intro">
                            <span class="section-kicker">Get In Touch</span>
                            <h2 class="section-title mb-3">Have questions? We make reaching the clinic simple, warm, and stress-free.</h2>
                            <p class="section-subtitle">
                                Whether you need help booking an appointment, choosing the nearest clinic, or asking about
                                treatment options, our team is ready to guide you.
                            </p>

                            <div class="contact-page-points">
                                <?php foreach ($contactPoints as $point): ?>
                                    <span class="contact-page-point">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <?= esc($point) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>

                            <div class="row g-3 contact-quick-grid">
                                <?php foreach ($contactHighlights as $highlight): ?>
                                    <div class="col-md-4">
                                        <article class="contact-quick-card">
                                            <div class="contact-quick-card-icon">
                                                <i class="fa-solid <?= esc($highlight['icon']) ?>"></i>
                                            </div>
                                            <strong><?= esc($highlight['title']) ?></strong>
                                            <span><?= esc($highlight['value']) ?></span>
                                            <p><?= esc($highlight['description']) ?></p>
                                        </article>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="contact-hero-actions">
                                <a href="<?= esc($primaryPhoneLink, 'attr') ?>" class="cta-call">
                                    <i class="fa-solid fa-phone"></i>
                                    Call <?= esc($primaryPhoneDisplay) ?>
                                </a>
                                <a href="<?= esc($primaryWhatsappLink, 'attr') ?>" target="_blank" rel="noopener"
                                    class="cta-whatsapp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    Chat on WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div id="contact-booking" class="contact-book-card">
                            <div class="contact-book-card-header">
                                <span class="contact-book-card-label">Book an Appointment</span>
                                <h3>Share your details and our team will contact you shortly.</h3>
                                <p>Use the form below and we will help you with the next available slot.</p>
                            </div>

                            <?php if ($contactSuccess): ?>
                                <div class="alert alert-success" role="alert">
                                    <?= esc($contactSuccess) ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($contactError): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?= esc($contactError) ?>
                                </div>
                            <?php endif; ?>

                            <form action="<?= base_url('contact') ?>" method="post" class="contact-book-form">
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <input type="text" name="name" class="form-control" placeholder="Full Name"
                                        value="<?= esc($contactOldInput['name'] ?? '') ?>" required>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <input type="tel" name="phone" class="form-control" placeholder="Phone Number"
                                            value="<?= esc($contactOldInput['phone'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" name="email" class="form-control" placeholder="Email Address"
                                            value="<?= esc($contactOldInput['email'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <textarea name="message" rows="4" class="form-control"
                                        placeholder="Tell us how we can help"><?= esc($contactOldInput['message'] ?? '') ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 submit-btn contact-book-btn mt-3">
                                    Request a Call Back
                                </button>
                            </form>

                            <div class="contact-book-meta">
                                <span><i class="fa-solid fa-clock"></i> Response during clinic hours</span>
                                <span><i class="fa-solid fa-heart"></i> Supportive care for kids and adults</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact-locations" class="location-showcase-section py-5">
        <div class="container">
            <div class="location-showcase-shell">
                <div class="location-showcase-layout">
                    <div class="location-showcase-intro">
                        <div class="section-heading text-center">
                            <span class="section-kicker">Our Clinics</span>
                            <h2 class="section-title mb-3">Visit Our Locations</h2>
                            <p class="section-subtitle">
                                We now highlight three branches across Kharadi, Hadapsar, and Keshav Nagar so visitors
                                can quickly spot the nearest clinic and open the map in one click.
                            </p>
                        </div>

                        <div class="location-showcase-pills text-center">
                            <?php foreach ($clinicLocations as $location): ?>
                                <span>
                                    <i class="fa-solid fa-location-dot"></i>
                                    <?= esc($location['location_name']) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="location-showcase-cards-grid">
                        <?php foreach ($clinicLocations as $location): ?>
                            <div class="location-showcase-card-item">
                                <article class="location-spotlight-card <?= esc($location['card_class']) ?>">
                                    <div class="location-spotlight-media location-spotlight-media--map">
                                        <div class="location-spotlight-map-frame">
                                            <iframe src="<?= esc($location['map_embed_url'], 'attr') ?>"
                                                title="<?= esc($location['location_name'], 'attr') ?> map"
                                                allowfullscreen="" loading="lazy"
                                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                                        </div>
                                    </div>

                                    <div class="location-spotlight-content">
                                        <div class="location-spotlight-topline">
                                            <span class="location-spotlight-index"><?= esc($location['location_name']) ?></span>
                                            <span class="location-spotlight-open">Open 7 Days</span>
                                        </div>

                                        <p class="location-spotlight-subtitle"><?= esc($location['subtitle']) ?></p>
                                        <p class="location-spotlight-address"><?= esc($location['address']) ?></p>

                                        <div class="location-spotlight-meta">
                                            <div>
                                                <i class="fa-solid fa-stethoscope"></i>
                                                <span><?= esc($location['meta_service']) ?></span>
                                            </div>
                                            <a href="<?= esc($location['phone_link'], 'attr') ?>" class="location-spotlight-meta-link">
                                                <i class="fa-solid fa-phone"></i>
                                                <span><?= esc($location['phone_display']) ?></span>
                                            </a>
                                        </div>

                                        <div class="location-spotlight-actions">
                                            <a href="<?= esc($location['map_link'], 'attr') ?>" target="_blank" rel="noopener"
                                                class="location-spotlight-btn location-spotlight-btn--icon location-spotlight-btn--direction"
                                                aria-label="Directions for <?= esc($location['location_name']) ?>"
                                                title="Directions for <?= esc($location['location_name']) ?>">
                                                <i class="fa-solid fa-location-arrow"></i>
                                            </a>
                                            <a href="<?= esc($location['phone_link'], 'attr') ?>"
                                                class="location-spotlight-btn location-spotlight-btn--icon location-spotlight-btn--call"
                                                aria-label="Call <?= esc($location['location_name']) ?>"
                                                title="Call <?= esc($location['location_name']) ?>">
                                                <i class="fa-solid fa-phone"></i>
                                            </a>
                                            <a href="<?= esc($location['whatsapp_link'], 'attr') ?>" target="_blank" rel="noopener"
                                                class="location-spotlight-btn location-spotlight-btn--icon location-spotlight-btn--whatsapp"
                                                aria-label="WhatsApp <?= esc($location['location_name']) ?>"
                                                title="WhatsApp <?= esc($location['location_name']) ?>">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-page-hours">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4">
                    <article class="contact-hours-card contact-hours-card--feature">
                        <span class="section-kicker">Clinic Hours</span>
                        <h3>Clear timings make planning easier for busy families.</h3>
                        <p>
                            Reach out before you visit if you want help selecting the right branch, service, or
                            appointment window.
                        </p>
                    </article>
                </div>

                <?php foreach ($clinicHours as $hours): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="contact-hours-card">
                            <div class="contact-hours-icon">
                                <i class="fa-solid <?= esc($hours['icon']) ?>"></i>
                            </div>
                            <h4><?= esc($hours['label']) ?></h4>
                            <p class="contact-hours-time"><?= esc($hours['time']) ?></p>
                            <p class="contact-hours-copy"><?= esc($hours['description']) ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="contact-page-cta">
        <div class="container">
            <div class="contact-page-cta-shell">
                <div class="contact-page-cta-copy">
                    <span class="section-kicker">Have Questions?</span>
                    <h2>Ask about appointments, treatments, directions, or your child&rsquo;s first visit.</h2>
                    <p>
                        Our team can help you choose the nearest clinic, understand visit timings, and guide you before
                        you book so the experience feels easier from the start.
                    </p>

                    <div class="contact-page-cta-tags">
                        <?php foreach ($contactTags as $tag): ?>
                            <span class="contact-page-cta-tag"><?= esc($tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="contact-page-cta-actions">
                    <a href="<?= esc($primaryPhoneLink, 'attr') ?>" class="cta-call">
                        <i class="fa-solid fa-phone"></i>
                        Call <?= esc($primaryPhoneDisplay) ?>
                    </a>
                    <a href="<?= esc($primaryWhatsappLink, 'attr') ?>" target="_blank" rel="noopener"
                        class="cta-whatsapp">
                        <i class="fa-brands fa-whatsapp"></i>
                        Chat on WhatsApp
                    </a>
                    <a href="#contact-locations" class="contact-page-secondary-link">
                        <i class="fa-solid fa-location-dot"></i>
                        View All Locations
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?= $this->endSection() ?>

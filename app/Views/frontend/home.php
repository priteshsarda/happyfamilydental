<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<!-- Banner -->
<section class="banner">
    <img src="<?= base_url('assets/frontend/images/banner/home1.png') ?>" alt="About Happy Family Dental Clinic"
        class="img-fluid">
</section>

<section class="stats-strip px-3 d-none">
    <div class="stats-container">
        <div class="stat-inline">
            <i class="fa-solid fa-user-group"></i>
            <span><strong>30L+</strong> Happy Patients</span>
        </div>
        <div class="stat-inline">
            <i class="fa-solid fa-calendar-check"></i>
            <span><strong>15+</strong> Years</span>
        </div>
        <div class="stat-inline">
            <i class="fa-regular fa-calendar"></i>
            <span><strong>7 Days</strong> Open</span>
        </div>
        <div class="stat-inline">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <span><strong>55K+</strong> Implants</span>
        </div>
        <div class="stat-inline">
            <i class="fa-solid fa-teeth"></i>
            <span><strong>7.8K+</strong> Dentures</span>
        </div>
        <div class="stat-inline">
            <i class="fa-regular fa-gem"></i>
            <span><strong>2L+</strong> Crowns</span>
        </div>
        <div class="stat-inline">
            <i class="fa-solid fa-star"></i>
            <span>
                <strong>4.8</strong> Rating
            </span>
        </div>
    </div>
</section>

<section class="dentistry-section pt-5">
    <div class="container">
        <h2 class="section-title text-center mb-5 d-none">Our Specialities</h2>

        <div class="row g-4 justify-content-center dentistry-wrapper">

            <!-- CARD 1 -->
            <div class="col-lg-3 col-md-6">
                <a href="<?= base_url('services/kids-dentistry') ?>" class="dentistry-card"
                    aria-label="View Kids Dentistry page">
                    <div class="dentistry-img">
                        <img src="<?= base_url('assets/frontend/images/speciality/kids-.png') ?>" class="img-fluid"
                            alt="Kids Dentistry">
                    </div>
                    <h5>Kids Dentistry</h5>
                    <span class="dentistry-line blue-line"></span>
                </a>
            </div>

            <!-- CARD 2 -->
            <div class="col-lg-3 col-md-6">
                <a href="<?= base_url('services/family-dentistry') ?>" class="dentistry-card"
                    aria-label="View Family Dentistry page">
                    <div class="dentistry-img">
                        <img src="<?= base_url('assets/frontend/images/speciality/family-.png') ?>" class="img-fluid"
                            alt="Family Dentistry">
                    </div>
                    <h5>Family Dentistry</h5>
                    <span class="dentistry-line pink-line"></span>
                </a>
            </div>

            <!-- CARD 3 -->
            <div class="col-lg-3 col-md-6">
                <a href="<?= base_url('services/orthodontics') ?>" class="dentistry-card"
                    aria-label="View Orthodontics page">
                    <div class="dentistry-img">
                        <img src="<?= base_url('assets/frontend/images/speciality/ortho-.png') ?>" class="img-fluid"
                            alt="Orthodontics">
                    </div>
                    <h5>Orthodontics</h5>
                    <span class="dentistry-line purple-line"></span>
                </a>
            </div>

            <!-- CARD 4 -->
            <div class="col-lg-3 col-md-6">
                <a href="<?= base_url('services/laser-tongue-tie-surgery') ?>" class="dentistry-card"
                    aria-label="View Laser Tongue Tie Surgery page">
                    <div class="dentistry-img">
                        <img src="<?= base_url('assets/frontend/images/speciality/laser-.png') ?>" class="img-fluid"
                            alt="Laser Tongue Tie Surgery">
                    </div>
                    <h5>Laser Tongue Tie Surgery</h5>
                    <span class="dentistry-line green-line"></span>
                </a>
            </div>

        </div>
    </div>
</section>

<section class="home-special-section home-special-section-images py-5">
    <div class="container">
        <div class="home-special-shell">
            <div class="section-heading text-center">
                <span class="section-kicker">Comfort-Focused Care</span>
                <h2 class="section-title mb-3">Comfort-First Dental Care Under One Roof</h2>
                <p class="section-subtitle">
                    A warm, modern care experience with gentle techniques, calming support, and specialist-led treatment
                    designed to help every visit feel easier for your family.
                </p>
            </div>

            <div class="row g-4 justify-content-center mt-2">
                <div class="col-lg-4 col-md-6">
                    <div class="home-special-card">
                        <div class="home-special-card-media">
                            <span class="home-special-photo">
                                <img src="<?= base_url('assets/frontend/images/home-special/painless-injection.jpeg') ?>"
                                    alt="Painless Injection treatment" class="home-special-photo-image">
                            </span>
                        </div>
                        <div class="home-special-content">
                            <span class="home-special-card-label">Gentle Start</span>
                            <h5>Painless Injection</h5>
                            <p>Gentle techniques to make treatment more comfortable from the very beginning.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="home-special-card">
                        <div class="home-special-card-media">
                            <span class="home-special-photo">
                                <img src="<?= base_url('assets/frontend/images/home-special/laughing-gas.jpeg') ?>"
                                    alt="Laughing Gas treatment" class="home-special-photo-image">
                            </span>
                        </div>
                        <div class="home-special-content">
                            <span class="home-special-card-label">Calm Support</span>
                            <h5>Laughing Gas</h5>
                            <p>Safe sedation support that helps anxious patients stay calm and relaxed.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="home-special-card">
                        <div class="home-special-card-media">
                            <span class="home-special-photo">
                                <img src="<?= base_url('assets/frontend/images/home-special/trained-dental-staff.jpeg') ?>"
                                    alt="Trained Dental Staff" class="home-special-photo-image">
                            </span>
                        </div>
                        <div class="home-special-content">
                            <span class="home-special-card-label">Trusted Team</span>
                            <h5>Trained Dental Staff</h5>
                            <p>Supportive staff focused on hygiene, patient care, and a smooth visit experience.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="home-special-card">
                        <div class="home-special-card-media">
                            <span class="home-special-photo">
                                <img src="<?= base_url('assets/frontend/images/home-special/treatment-by-specialist.jpeg') ?>"
                                    alt="Treatment by Specialists" class="home-special-photo-image">
                            </span>
                        </div>
                        <div class="home-special-content">
                            <span class="home-special-card-label">Expert Care</span>
                            <h5>Treatment by Specialists</h5>
                            <p>Specialist-led care for precise diagnosis, planning, and better treatment outcomes.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="home-special-card">
                        <div class="home-special-card-media">
                            <span class="home-special-photo">
                                <img src="<?= base_url('assets/frontend/images/home-special/laser-dentistry.jpeg') ?>"
                                    alt="Laser Dentistry treatment" class="home-special-photo-image">
                            </span>
                        </div>
                        <div class="home-special-content">
                            <span class="home-special-card-label">Modern Methods</span>
                            <h5>Laser Dentistry</h5>
                            <p>Modern laser-assisted care designed for comfort in selected dental procedures.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="home-special-card">
                        <div class="home-special-card-media">
                            <span class="home-special-photo">
                                <img src="<?= base_url('assets/frontend/images/home-special/general-anesthesia.jpeg') ?>"
                                    alt="General Anesthesia treatment" class="home-special-photo-image">
                            </span>
                        </div>
                        <div class="home-special-content">
                            <span class="home-special-card-label">Advanced Support</span>
                            <h5>General Anesthesia</h5>
                            <p>Advanced treatment support for complex cases and patients needing deeper care.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section py-5 bg-white d-none">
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


<section class="section py-5">
    <div class="container">
        <div class="section-heading text-center">
            <span class="section-kicker">Patient Stories</span>
            <h2 class="section-title mb-3">What Our Patients Say</h2>
            <p class="section-subtitle">Real experiences that reflect our focus on comfort, professionalism, and
                beautiful results.</p>
        </div>
        <div class="testimonial-owl-carousel owl-carousel">
            <div class="testimonial-card">
                <div class="testimonial-quote">&ldquo;</div>
                <p class="testimonial-text">
                    Amazing experience! The team is extremely professional and caring.
                    They made me feel completely comfortable throughout the treatment.
                </p>
                <div class="testimonial-author">
                    <div>
                        <strong>Rahul Sharma</strong>
                        <span>Software Engineer</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-quote">&ldquo;</div>
                <p class="testimonial-text">
                    Highly recommended clinic. My smile has never looked better!
                    The teeth whitening results were outstanding and done with zero pain.
                </p>
                <div class="testimonial-author">
                    <div>
                        <strong>Sneha Patel</strong>
                        <span>Teacher</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-quote">&ldquo;</div>
                <p class="testimonial-text">
                    Very modern clinic with friendly and highly skilled doctors.
                    The root canal treatment was completely painless. Best dental experience ever!
                </p>
                <div class="testimonial-author">
                    <div>
                        <strong>Amit Verma</strong>
                        <span>Business Owner</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<?php
$buildAppointmentWhatsappLink = static function (string $phoneNumber, string $locationName): string {
    return 'https://wa.me/' . $phoneNumber . '?text=' . rawurlencode(
        "Hello, I would like to book an appointment at the {$locationName} clinic."
    );
};

$locationSpotlightSubtitle = 'HAPPY KIDS & FAMILY DENTAL CLINIC. Orthodontics & Tongue Tie Center';

$locationShowcaseItems = [
    [
        'card_class' => 'location-spotlight-card--blue',
        'location_name' => 'Kharadi',
        'badge' => 'Fountain Road, Kharadi',
        'subtitle' => $locationSpotlightSubtitle,
        'address' => 'Gate Number 4, Clover Galleria 02, Fountain Road,  near Forest Society, EON Free Zone, Kharadi, Pune, Maharashtra 411014',
        'phone_display' => '+91 8600100430',
        'phone_link' => 'tel:+918600100430',
        'whatsapp_link' => $buildAppointmentWhatsappLink('918600100430', 'Kharadi'),
        'map_link' => 'https://www.google.com/maps/search/?api=1&query=Happy+Kid+Dental+Clinic+Children+Dentist+Orthodontics+Tongue+Tie+Center+Kharadi+Pune',
        'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d50898.100781314795!2d73.91308564506119!3d18.527818718367477!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c34ca07efdd1%3A0xe062e822a5e20784!2sHappy%20Kid%20Dental%20Clinic%20%7C%20Children%20Dentist%20%7C%20Orthodontics%20%26%20Tongue%20Tie%20Center!5e0!3m2!1sen!2sin!4v1776358331643!5m2!1sen!2sin',
        'meta_service' => 'Best suited for pediatric, orthodontic and tongue tie visits',
    ],
    [
        'card_class' => 'location-spotlight-card--rose',
        'location_name' => 'Hadapsar',
        'badge' => 'Hadapsar',
        'subtitle' => $locationSpotlightSubtitle,
        'address' => 'City Center, near Vaibhav Complex, Laxmi Vihar, Hadapsar, Pune, Maharashtra 411028',
        'phone_display' => '+91 8600001623',
        'phone_link' => 'tel:+918600001623',
        'whatsapp_link' => $buildAppointmentWhatsappLink('918600001623', 'Hadapsar'),
        'map_link' => 'https://www.google.com/maps/search/?api=1&query=Happy+Kid+Dental+Clinic+Hadapsar+Pune',
        'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d236.47455124216705!2d73.92972506582741!3d18.502094110765682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c17c1af079ef%3A0xac31b5942c5c0515!2sHappy%20Kid%20Dental%20Clinic%20%7C%20Children%20Dentist%20%7C%20Braces%20%7C%20Tongue%20Tie%20Specialist%20%7C%20Best%20Kids%20Dentist%20In%20Hadapsar!5e0!3m2!1sen!2sin!4v1776358392137!5m2!1sen!2sin',
        'meta_service' => 'Ideal for kids dental care, braces and tongue tie treatment',
    ],
    [
        'card_class' => 'location-spotlight-card--mint',
        'location_name' => 'Keshav Nagar',
        'badge' => 'Keshav Nagar, Mundhwa',
        'subtitle' => $locationSpotlightSubtitle,
        'address' => 'Shop No. 4, GODREJ REJUVE, Ground Floor,near Renuka Mata Mandir, Keshav Nagar, Pune, Maharashtra 411036',
        'phone_display' => '+91 9766662531',
        'phone_link' => 'tel:+919766662531',
        'whatsapp_link' => $buildAppointmentWhatsappLink('919766662531', 'Keshav Nagar'),
        'map_link' => 'https://www.google.com/maps/search/?api=1&query=Happy+Kid+and+Family+Dental+Clinic+Keshav+Nagar+Pune',
        'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15131.056255640633!2d73.92705188904254!3d18.5395610487743!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c371ee8c3e71%3A0x2566c7fb24fb98b2!2sHappy%20Kid%20%26%20Family%20Dental%20Clinic!5e0!3m2!1sen!2sin!4v1776358553880!5m2!1sen!2sin',
        'meta_service' => 'A family-friendly clinic for both children and adults',
    ],
];
?>
<section id="home-location-showcase" class="location-showcase-section py-5">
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
                        <span><i class="fa-solid fa-location-dot"></i> Kharadi</span>
                        <span><i class="fa-solid fa-location-dot"></i> Hadapsar</span>
                        <span><i class="fa-solid fa-location-dot"></i> Keshav Nagar</span>
                    </div>

                    <div class="location-showcase-contact d-none">
                        <a href="<?= base_url('contact') ?>" class="btn btn-primary">Book Appointment</a>
                        <a href="<?= base_url('contact') ?>" class="location-showcase-call">
                            <i class="fa-solid fa-comments"></i>
                            <span>Talk To Our Team</span>
                        </a>
                    </div>
                </div>

                <div id="home-location-showcase-cards" class="location-showcase-cards-grid">
                    <?php foreach ($locationShowcaseItems as $index => $locationItem): ?>
                        <div class="location-showcase-card-item">
                            <article class="location-spotlight-card <?= esc($locationItem['card_class']) ?>">
                                <div class="location-spotlight-media location-spotlight-media--map">
                                    <div class="location-spotlight-map-frame">
                                        <iframe src="<?= esc($locationItem['map_embed_url'], 'attr') ?>"
                                            title="<?= esc($locationItem['location_name'], 'attr') ?> map"
                                            allowfullscreen="" loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                                    </div>
                                </div>

                                <div class="location-spotlight-content">
                                    <div class="location-spotlight-topline">
                                        <span class="location-spotlight-index"><?= esc($locationItem['location_name']) ?></span>
                                        <span class="location-spotlight-open">Open 7 Days</span>
                                    </div>

                                    <p class="location-spotlight-subtitle"><?= esc($locationItem['subtitle']) ?></p>
                                    <p class="location-spotlight-address"><?= esc($locationItem['address']) ?></p>

                                    <div class="location-spotlight-meta">
                                        <div>
                                            <i class="fa-solid fa-stethoscope"></i>
                                            <span><?= esc($locationItem['meta_service']) ?></span>
                                        </div>
                                        <a href="<?= esc($locationItem['phone_link'], 'attr') ?>" class="location-spotlight-meta-link">
                                            <i class="fa-solid fa-phone"></i>
                                            <span><?= esc($locationItem['phone_display']) ?></span>
                                        </a>
                                    </div>

                                    <div class="location-spotlight-actions">
                                        <a href="<?= esc($locationItem['map_link'], 'attr') ?>" target="_blank" rel="noopener"
                                            class="location-spotlight-btn location-spotlight-btn--icon location-spotlight-btn--direction"
                                            aria-label="Directions for <?= esc($locationItem['location_name']) ?>"
                                            title="Directions for <?= esc($locationItem['location_name']) ?>">
                                            <i class="fa-solid fa-location-arrow"></i>
                                        </a>
                                        <a href="<?= esc($locationItem['phone_link'], 'attr') ?>"
                                            class="location-spotlight-btn location-spotlight-btn--icon location-spotlight-btn--call"
                                            aria-label="Call <?= esc($locationItem['location_name']) ?>"
                                            title="Call <?= esc($locationItem['location_name']) ?>">
                                            <i class="fa-solid fa-phone"></i>
                                        </a>
                                        <a href="<?= esc($locationItem['whatsapp_link'], 'attr') ?>" target="_blank" rel="noopener"
                                            class="location-spotlight-btn location-spotlight-btn--icon location-spotlight-btn--whatsapp"
                                            aria-label="WhatsApp <?= esc($locationItem['location_name']) ?>"
                                            title="WhatsApp <?= esc($locationItem['location_name']) ?>">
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

<div id="videoModal" class="video-modal">
    <div class="video-modal-content">
        <span class="close-video">&times;</span>
        <iframe id="videoFrame" src="" frameborder="0" allowfullscreen></iframe>
    </div>
</div>

<?= $this->endSection() ?>
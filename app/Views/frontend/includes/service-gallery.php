<?php
$serviceGallerySectionClass = $serviceGallerySectionClass ?? 'kids-service-section service-gallery-section';
$serviceGalleryKicker = $serviceGalleryKicker ?? 'Service Gallery';
$serviceGalleryTitle = $serviceGalleryTitle ?? 'A closer look at our care.';
$serviceGallerySubtitle = $serviceGallerySubtitle ?? '';
$serviceGalleryImages = $serviceGalleryImages ?? [];
?>

<?php if (!empty($serviceGalleryImages)): ?>
    <section class="<?= esc($serviceGallerySectionClass) ?>">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker"><?= esc($serviceGalleryKicker) ?></span>
                <h2 class="section-title mb-3"><?= esc($serviceGalleryTitle) ?></h2>
                <?php if ($serviceGallerySubtitle !== ''): ?>
                    <p class="section-subtitle">
                        <?= esc($serviceGallerySubtitle) ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="service-gallery owl-carousel service-gallery-carousel service-gallery-lightbox">
                <?php foreach ($serviceGalleryImages as $galleryImage): ?>
                    <article class="service-gallery-card">
                        <a href="<?= esc(base_url($galleryImage['src'])) ?>" class="service-gallery-link"
                            aria-label="Open <?= esc($galleryImage['title']) ?> image">
                            <img src="<?= esc(base_url($galleryImage['src'])) ?>"
                                alt="<?= esc($galleryImage['alt']) ?>" loading="lazy">
                        </a>
                        <div class="service-gallery-card-body">
                            <h3><?= esc($galleryImage['title']) ?></h3>
                            <p><?= esc($galleryImage['description']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

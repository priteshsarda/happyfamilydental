<?php
$internalPageTitle = $internalPageTitle ?? 'Page Title';
$internalBreadcrumbs = $internalBreadcrumbs ?? [
    ['label' => 'Home', 'url' => base_url('/')],
    ['label' => $internalPageTitle],
];
?>

<section class="inner-page-banner">
    <div class="container">
        <div class="inner-page-banner-shell">
            <h1 class="inner-page-banner-title"><?= esc($internalPageTitle) ?></h1>

            <nav class="inner-page-breadcrumb" aria-label="Breadcrumb">
                <?php foreach ($internalBreadcrumbs as $index => $breadcrumb): ?>
                    <?php if ($index > 0): ?>
                        <span class="inner-page-breadcrumb-separator">/</span>
                    <?php endif; ?>

                    <?php if (!empty($breadcrumb['url'])): ?>
                        <a href="<?= esc($breadcrumb['url']) ?>"><?= esc($breadcrumb['label']) ?></a>
                    <?php else: ?>
                        <span aria-current="page"><?= esc($breadcrumb['label']) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>
</section>
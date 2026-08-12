<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="hero position-relative text-white mb-5">
    <img src="<?= base_url('assets/images/background-hero.jpg') ?>" class="hero-img w-100" alt="Hero background">
    <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
        <div class="container-fluid py-3">
            <span class="badge-category px-3 py-2 rounded-pill d-inline-block mb-3">Update Harian</span>
            <h1 class="display-6 fw-bold">Kabar Teknologi Terbaru</h1>
            <p class="col-md-8 fs-5 text-white-50">Update seputar gadget, software, internet, startup, dan kecerdasan buatan, disajikan ringkas dan terkini.</p>
            <a class="btn btn-accent btn-lg" href="<?= base_url('article') ?>">Lihat Semua Artikel</a>
        </div>
    </div>
</div>

<h2 class="h4 mb-3">Artikel Terbaru</h2>

<?php if (empty($latestArticle)) : ?>
    <div class="alert alert-info">Belum ada artikel yang dipublikasikan.</div>
<?php else : ?>
    <div class="row g-4">
        <?php foreach ($latestArticle as $item) : ?>
            <div class="col-md-4">
                <div class="card h-100 article-card shadow-sm">
                    <div class="article-img-wrapper">
                        <?php $coverSrc = !empty($item['cover']) ? base_url('uploads/article/' . esc($item['cover'])) : base_url('assets/images/cover.png'); ?>
                        <img src="<?= $coverSrc ?>" class="card-img-top" alt="<?= esc($item['title']) ?>">
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <span class="badge-category mb-3 align-self-start"><?= esc($item['category_name']) ?></span>
                        <h5 class="card-title mb-3 fw-bold" style="line-height: 1.4;"><?= esc($item['title']) ?></h5>
                        <p class="card-text text-muted small mb-4">
                            <i class="fa-regular fa-user me-1"></i> <?= esc($item['posted_by_alias']) ?>
                            &middot; <i class="fa-regular fa-calendar ms-1 me-1"></i> <?= date('d M Y', strtotime($item['publish_time'])) ?>
                        </p>
                        <a href="<?= base_url('article/' . $item['slug']) ?>" class="btn btn-outline-dark mt-auto rounded-pill px-4 fw-semibold" style="transition: all 0.2s ease;">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
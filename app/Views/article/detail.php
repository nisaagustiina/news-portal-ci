<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('article') ?>">Artikel</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($article['title']) ?></li>
            </ol>
        </nav>

        <article class="card article-card p-2">
            <div class="article-img-wrapper">
                <?php $bannerSrc = !empty($article['banner']) ? base_url('uploads/article/' . esc($article['banner'])) : base_url('assets/images/banner.png'); ?>
                <img src="<?= $bannerSrc ?>" class="card-img-top" alt="<?= esc($article['title']) ?>">
            </div>
            <div class="card-body p-5">
                <span class="badge-category mb-3 px-3 py-1 rounded d-inline-block"><?= esc($article['category_name']) ?></span>
                <h1 class="h2 fw-bold mb-3" style="line-height: 1.4;"><?= esc($article['title']) ?></h1>
                <p class="text-muted mb-4 small">
                    <i class="fa-regular fa-user me-1"></i> Ditulis oleh <strong class="text-dark"><?= esc($article['posted_by_alias']) ?></strong>
                    <span class="mx-2">&middot;</span> <i class="fa-regular fa-calendar me-1"></i> <?= date('d F Y', strtotime($article['publish_time'])) ?>
                </p>
                <?php if (! empty($article['intro'])) : ?>
                    <p class="lead text-muted mb-4" style="font-weight: 500;"><?= esc($article['intro']) ?></p>
                <?php endif; ?>
                <div class="article-content mt-4 pt-4 border-top" style="line-height: 1.8; font-size: 1.1rem;">
                    <?= $article['content'] ?>
                </div>
            </div>
        </article>

        <div class="mt-4">
            <a href="<?= base_url('article') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali ke Semua Artikel</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
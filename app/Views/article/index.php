<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h1 class="h4 mb-0">Semua Artikel</h1>
    <form class="d-flex" method="get" action="<?= base_url('article') ?>">
        <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            <?php foreach ($category as $c) : ?>
                <option value="<?= $c['id'] ?>" <?= (string) ($_GET['category'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>>
                    <?= esc($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if (empty($article)) : ?>
    <div class="alert alert-info">Tidak ada artikel untuk ditampilkan.</div>
<?php else : ?>
    <div class="row g-4">
        <?php foreach ($article as $item) : ?>
            <div class="col-md-4">
                <div class="card h-100 article-card shadow-sm">
                    <div class="article-img-wrapper">
                        <?php $coverSrc = !empty($item['cover']) ? base_url('uploads/article/' . esc($item['cover'])) : base_url('assets/images/cover.png'); ?>
                        <img src="<?= $coverSrc ?>" class="card-img-top" alt="<?= esc($item['title']) ?>">
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <span class="badge-category mb-3 align-self-start"><?= esc($item['category_name']) ?></span>
                        <h5 class="card-title mb-3 fw-bold" style="line-height: 1.4;"><?= esc($item['title']) ?></h5>
                        <?php if (! empty($item['intro'])) : ?>
                            <p class="card-text small text-muted mb-3"><?= esc(character_limiter(strip_tags($item['intro']), 90)) ?></p>
                        <?php endif; ?>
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

    <div class="mt-4 d-flex justify-content-center">
        <?= $pager->links('article', 'default_full') ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
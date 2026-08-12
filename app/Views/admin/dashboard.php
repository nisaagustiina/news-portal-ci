<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row g-4 mb-5">
    <div class="col-md-<?= isset($userCount) ? '4' : '6' ?>">
        <div class="card stat-card h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-4 stat-icon shadow-sm">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase small fw-bold tracking-wider mb-1">Total Artikel</div>
                    <div class="h2 mb-0 fw-bold"><?= (int) $articleCount ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-<?= isset($userCount) ? '4' : '6' ?>">
        <div class="card stat-card h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-4 stat-icon shadow-sm">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div>
                    <div class="text-muted text-uppercase small fw-bold tracking-wider mb-1">Kategori</div>
                    <div class="h2 mb-0 fw-bold"><?= (int) $categoryCount ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php if (isset($userCount)) : ?>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="text-white rounded-circle d-flex align-items-center justify-content-center me-4 stat-icon shadow-sm" style="background: linear-gradient(135deg, var(--accent), #3b82f6);">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase small fw-bold tracking-wider mb-1">Total User</div>
                        <div class="h2 mb-0 fw-bold"><?= (int) $userCount ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
        <h5 class="mb-0 fw-bold">Artikel Terbaru</h5>
    </div>
    <div class="card-body p-4">
        <?php if (empty($latestArticles)) : ?>
            <p class="text-muted mb-0 text-center py-5"><i class="fa-regular fa-folder-open fa-2x mb-3 d-block text-black-50"></i>Belum ada artikel yang dipublikasikan.</p>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-3">Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Status</th>
                            <th class="pe-3">Tanggal Publikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($latestArticles as $item) : ?>
                            <tr>
                                <td class="ps-3 fw-medium"><?= esc($item['title']) ?></td>
                                <td><span class="badge-category"><?= esc($item['category_name']) ?></span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted" style="width: 32px; height: 32px;"><i class="fa-solid fa-user small"></i></div>
                                        <?= esc($item['posted_by_alias']) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($item['publish']) : ?>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Publish</span>
                                    <?php else : ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-3 text-muted small"><i class="fa-regular fa-clock me-1"></i> <?= date('d M Y', strtotime($item['publish_time'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

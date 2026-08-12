<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('admin/article/add') ?>" class="btn btn-accent">
        <i class="fa-solid fa-plus"></i> Tambah Artikel
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <?php if (empty($article)) : ?>
            <p class="text-muted text-center py-5 mb-0"><i class="fa-regular fa-folder-open fa-2x mb-3 d-block text-black-50"></i>Belum ada artikel. Silakan tambah artikel baru.</p>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-3" style="width:80px;">Cover</th>
                            <th>Judul Artikel</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="pe-3" style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($article as $item) : ?>
                            <tr>
                                <td class="ps-3">
                                    <img src="<?= base_url('uploads/article/' . esc($item['cover'])) ?>" alt="" style="width:64px;height:48px;object-fit:cover;border-radius:.35rem;">
                                </td>
                                <td class="fw-medium"><?= esc($item['title']) ?></td>
                                <td><span class="badge-category"><?= esc($item['category_name']) ?></span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted" style="width: 28px; height: 28px;"><i class="fa-solid fa-user small"></i></div>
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
                                <td class="text-muted small"><?= date('d M Y', strtotime($item['publish_time'])) ?></td>
                                <td class="pe-3">
                                    <div class="d-flex gap-2">
                                        <a href="<?= base_url('admin/article/' . $item['id'] . '/edit') ?>" class="btn btn-sm btn-light text-primary rounded-circle" style="width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="<?= base_url('admin/article/' . $item['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus artikel \'<?= esc($item['title'], 'js') ?>\'? Tindakan ini tidak bisa dibatalkan.');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-light text-danger rounded-circle" style="width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    <?= $pager->links('article', 'default_full') ?>
</div>

<?= $this->endSection() ?>

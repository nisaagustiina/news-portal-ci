<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('admin/category/add') ?>" class="btn btn-accent">
        <i class="fa-solid fa-plus"></i> Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <?php if (empty($category)) : ?>
            <p class="text-muted p-3 text-center mb-0">Belum ada kategori.</p>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama Kategori</th>
                            <th>Slug</th>
                            <th class="pe-3" style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($category as $item) : ?>
                            <tr>
                                <td class="ps-3 fw-medium">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted" style="width: 32px; height: 32px;"><i class="fa-solid fa-tags small"></i></div>
                                        <?= esc($item['name']) ?>
                                    </div>
                                </td>
                                <td><code class="bg-light px-2 py-1 rounded text-secondary"><?= esc($item['slug']) ?></code></td>
                                <td class="pe-3">
                                    <div class="d-flex gap-2">
                                        <a href="<?= base_url('admin/category/' . $item['id'] . '/edit') ?>" class="btn btn-sm btn-light text-primary rounded-circle" style="width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="<?= base_url('admin/category/' . $item['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus kategori \'<?= esc($item['name'], 'js') ?>\'?');">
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

<?= $this->endSection() ?>

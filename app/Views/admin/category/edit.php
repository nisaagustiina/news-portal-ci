<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card shadow-sm border-0" style="max-width:500px;">
    <div class="card-body">
        <form action="<?= base_url('admin/category/' . $category['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= esc(old('name') ?: $category['name']) ?>" minlength="3" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent"><i class="fa-solid fa-save"></i> Perbarui</button>
                <a href="<?= base_url('admin/category') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

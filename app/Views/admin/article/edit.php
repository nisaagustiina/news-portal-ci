<?= $this->extend('layouts/admin') ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
    #editor-content { min-height: 250px; background: #fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="<?= base_url('admin/article/' . $article['id']) ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="title" class="form-label">Judul</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= esc(old('title') ?: $article['title']) ?>" minlength="10" required>
                <div class="form-text">Minimal 10 karakter</div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($category as $c) : ?>
                            <option value="<?= $c['id'] ?>" <?= (old('category_id') ?: $article['category_id']) == $c['id'] ? 'selected' : '' ?>>
                                <?= esc($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="posted_by_alias" class="form-label">Penulis</label>
                    <input type="text" class="form-control" id="posted_by_alias" name="posted_by_alias" value="<?= esc(old('posted_by_alias') ?: $article['posted_by_alias']) ?>" minlength="3" required>
                    <div class="form-text">Minimal 3 karakter</div>
                </div>
            </div>

            <div class="mb-3">
                <label for="intro" class="form-label">Intro <span class="text-muted small">(opsional)</span></label>
                <textarea class="form-control" id="intro" name="intro" rows="2"><?= esc(old('intro') ?: $article['intro']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="publish_time" class="form-label">Tanggal Publikasi</label>
                    <input type="date" class="form-control" id="publish_time" name="publish_time" value="<?= esc(old('publish_time') ?: $article['publish_time']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="cover" class="form-label">Cover</label>
                    <input type="file" class="form-control" id="cover" name="cover" accept="image/png,image/jpeg,image/webp">
                    <div class="form-text">Kosongkan jika tidak diganti</div>
                    <img src="<?= base_url('uploads/article/' . esc($article['cover'])) ?>" alt="" class="mt-2" style="width:90px;height:65px;object-fit:cover;border-radius:.25rem;">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="banner" class="form-label">Banner <span class="text-muted small">(opsional)</span></label>
                    <input type="file" class="form-control" id="banner" name="banner" accept="image/png,image/jpeg,image/webp">
                    <?php if ($article['banner']) : ?>
                        <img src="<?= base_url('uploads/article/' . esc($article['banner'])) ?>" alt="" class="mt-2" style="width:90px;height:65px;object-fit:cover;border-radius:.25rem;">
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Status</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="publish" id="publish1" value="1" <?= (old('publish') ?? $article['publish']) == '1' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="publish1">Publish</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="publish" id="publish0" value="0" <?= (old('publish') ?? $article['publish']) == '0' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="publish0">Draft</label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>
                <div id="editor-content"><?= old('content') ?: $article['content'] ?></div>
                <textarea name="content" id="content" style="display:none;" required></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent"><i class="fa-solid fa-save"></i> Perbarui Artikel</button>
                <a href="<?= base_url('admin/article') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    const quill = new Quill('#editor-content', {
        theme: 'snow',
        placeholder: 'Tulis isi artikel di sini...',
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link'],
                ['clean']
            ]
        }
    });

    const contentField = document.getElementById('content');
    const form = contentField.closest('form');

    form.addEventListener('submit', function (e) {
        contentField.value = quill.root.innerHTML;
        const plainText = quill.getText().trim();
        if (plainText.length < 20) {
            e.preventDefault();
            alert('Isi artikel terlalu pendek. Tulis minimal beberapa kalimat.');
        }
    });
</script>
<?= $this->endSection() ?>

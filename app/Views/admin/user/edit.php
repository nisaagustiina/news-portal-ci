<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card shadow-sm border-0" style="max-width:560px;">
    <div class="card-body">
        <form action="<?= base_url('admin/user/' . $userData['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= esc(old('name') ?: $userData['name']) ?>" minlength="3" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= esc(old('username') ?: $userData['username']) ?>" minlength="3" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= esc(old('email') ?: $userData['email']) ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="8">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti password.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" minlength="8">
                </div>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="admin" <?= (old('role') ?: $userData['role']) === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="webdev" <?= (old('role') ?: $userData['role']) === 'webdev' ? 'selected' : '' ?>>Webdev</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-accent"><i class="fa-solid fa-save"></i> Perbarui</button>
                <a href="<?= base_url('admin/user') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

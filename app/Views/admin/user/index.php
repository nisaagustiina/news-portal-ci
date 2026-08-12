<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0"><i class="fa-solid fa-circle-info"></i> Halaman ini hanya bisa diakses oleh role <strong>webdev</strong>.</p>
    <a href="<?= base_url('admin/user/add') ?>" class="btn btn-accent">
        <i class="fa-solid fa-plus"></i> Tambah User
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <?php if (empty($users)) : ?>
            <p class="text-muted p-3 text-center mb-0">Belum ada user.</p>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="pe-3" style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $item) : ?>
                            <tr>
                                <td class="ps-3 fw-medium">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted" style="width: 32px; height: 32px;"><i class="fa-solid fa-user small"></i></div>
                                        <?= esc($item['name']) ?>
                                    </div>
                                </td>
                                <td class="text-muted">@<?= esc($item['username']) ?></td>
                                <td><?= esc($item['email']) ?></td>
                                <td><span class="role-badge <?= esc($item['role']) ?>"><?= esc($item['role']) ?></span></td>
                                <td class="pe-3">
                                    <div class="d-flex gap-2">
                                        <a href="<?= base_url('admin/user/' . $item['id'] . '/edit') ?>" class="btn btn-sm btn-light text-primary rounded-circle" style="width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <?php if ((int) $item['id'] !== (int) session()->get('user_id')) : ?>
                                            <form action="<?= base_url('admin/user/' . $item['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus user \'<?= esc($item['name'], 'js') ?>\'?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-light text-danger rounded-circle" style="width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;" title="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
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

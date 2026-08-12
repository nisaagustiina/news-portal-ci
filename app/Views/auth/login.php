<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - TeknoPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top right, #262c3a, #10131a 65%);
        }

        h1 { font-family: 'Sora', sans-serif; }

        .brand-mark {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #f0663a;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.4rem;
            margin: 0 auto 1rem;
        }

        .btn-accent {
            background-color: #f0663a;
            border-color: #f0663a;
            color: #fff;
            font-weight: 600;
        }

        .btn-accent:hover {
            background-color: #d94f24;
            border-color: #d94f24;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="brand-mark"><i class="fa-solid fa-microchip"></i></div>
                        <h1 class="h4 mb-1">Login Admin TeknoPortal</h1>
                        <p class="text-muted small mb-0">Masuk untuk mengelola artikel, kategori, dan user.</p>
                    </div>

                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('errors')) : ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('login') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?= esc(old('username')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-accent w-100">Masuk</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="<?= base_url('/') ?>" class="text-muted small"><i class="fa-solid fa-arrow-left"></i> Kembali ke situs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) . ' - Admin TeknoPortal' : 'Admin TeknoPortal' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0b1121;
            --ink-light: #161e31;
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --accent-glow: rgba(37, 99, 235, 0.25);
            --surface: #f4f7fe;
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --sidebar-width: 260px;
        }

        body {
            background-color: var(--surface);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, .brand {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
        }

        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--ink) 0%, var(--ink-light) 100%);
            color: #fff;
            box-shadow: 4px 0 24px rgba(0,0,0,0.06);
            width: var(--sidebar-width);
            position: fixed;
            z-index: 1000;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
        }

        .brand {
            font-weight: 800;
            font-size: 1.25rem;
            padding: 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            letter-spacing: 0.5px;
        }

        .brand span { color: #60a5fa; }

        .sidebar .section-label {
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.4);
            padding: 1.5rem 1.5rem 0.5rem;
            font-weight: 600;
        }

        .sidebar a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.8rem 1.5rem;
            font-weight: 500;
            font-size: 0.95rem;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            color: #fff;
            background: rgba(255,255,255,0.03);
            border-left-color: rgba(255,255,255,0.2);
            padding-left: 1.75rem;
        }

        .sidebar a.active {
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.15) 0%, transparent 100%);
            color: #60a5fa;
            border-left-color: var(--accent);
        }

        /* Top Navbar */
        .admin-navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.04);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Badges */
        .role-badge {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
        }

        .role-badge.webdev { background: rgba(139, 92, 246, 0.15); color: #7c3aed; }
        .role-badge.admin { background: rgba(37, 99, 235, 0.15); color: #2563eb; }

        /* Buttons */
        .btn-accent {
            background: linear-gradient(135deg, var(--accent), #3b82f6);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            box-shadow: 0 4px 12px var(--accent-glow);
            transition: all 0.2s ease;
        }

        .btn-accent:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px var(--accent-glow);
            color: #fff;
        }

        /* Cards & Tables */
        .card {
            background: var(--card-bg);
            border: none !important;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            font-size: 1.25rem;
        }

        .badge-category {
            background-color: rgba(37, 99, 235, 0.1);
            color: var(--accent);
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
        }

        /* Pagination */
        .pagination {
            gap: 0.4rem;
            justify-content: center;
        }
        .pagination .page-item .page-link {
            border: none;
            border-radius: 8px;
            min-width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--text-muted);
            background: rgba(0,0,0,0.02);
            transition: all 0.2s ease;
        }
        .pagination .page-item.active .page-link {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 4px 12px var(--accent-glow);
        }
        .pagination .page-item .page-link:hover:not(.active) {
            background: rgba(37, 99, 235, 0.1);
            color: var(--accent);
        }

        .table > :not(caption) > * > * {
            padding: 1rem 1.5rem;
            border-bottom-color: rgba(0,0,0,0.04);
            color: var(--text-main);
        }

        .table > thead {
            background-color: rgba(0,0,0,0.02);
        }
        
        .table > thead th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            border-bottom: none;
        }

        tbody tr {
            transition: background-color 0.2s ease;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .admin-navbar {
                padding: 1rem;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

<div class="d-flex">
    <div class="sidebar" id="adminSidebar">
        <div class="brand d-flex justify-content-between align-items-center">
            <div><i class="fa-solid fa-microchip"></i> Tekno<span>Portal</span></div>
            <button class="btn btn-sm btn-outline-light border-0 d-md-none" id="sidebarClose">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="section-label">Menu</div>
        <nav class="px-2 mt-2">
            <a href="<?= base_url('admin/dashboard') ?>" class="<?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge" style="width: 20px;"></i> Dashboard
            </a>
            <a href="<?= base_url('admin/article') ?>" class="<?= str_starts_with(uri_string(), 'admin/article') ? 'active' : '' ?>">
                <i class="fa-solid fa-newspaper" style="width: 20px;"></i> Artikel
            </a>
            <a href="<?= base_url('admin/category') ?>" class="<?= str_starts_with(uri_string(), 'admin/category') ? 'active' : '' ?>">
                <i class="fa-solid fa-tags" style="width: 20px;"></i> Kategori
            </a>
            <?php if (session()->get('role') === 'webdev') : ?>
                <a href="<?= base_url('admin/user') ?>" class="<?= str_starts_with(uri_string(), 'admin/user') ? 'active' : '' ?>">
                    <i class="fa-solid fa-users-gear" style="width: 20px;"></i> User
                </a>
            <?php endif; ?>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 1.5rem 1rem;">
            <a href="<?= base_url('/') ?>" target="_blank"><i class="fa-solid fa-eye" style="width: 20px;"></i> Lihat Website</a>
            <a href="<?= base_url('logout') ?>"><i class="fa-solid fa-right-from-bracket" style="width: 20px;"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <nav class="admin-navbar d-flex justify-content-between align-items-center">
            <button class="btn btn-light d-md-none shadow-sm rounded-circle" id="sidebarToggle" style="width: 40px; height: 40px;">
                <i class="fa-solid fa-bars"></i>
            </button>
            
            <span class="d-flex align-items-center gap-3 ms-auto">
                <span class="text-muted small d-none d-sm-inline">Halo, <strong class="text-dark"><?= esc(session()->get('name') ?? 'Admin') ?></strong></span>
                <span class="role-badge <?= esc(session()->get('role') ?? 'admin') ?>"><?= esc(session()->get('role') ?? 'admin') ?></span>
                <i class="fa-regular fa-circle-user fa-xl ms-2 text-muted"></i>
            </span>
        </nav>

        <div class="p-4 p-md-4 p-3">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')) : ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <h1 class="h4 mb-4 fw-bold"><?= esc($title ?? '') ?></h1>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('adminSidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');

    if(sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.add('show');
        });
    }

    if(sidebarClose) {
        sidebarClose.addEventListener('click', () => {
            sidebar.classList.remove('show');
        });
    }
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>

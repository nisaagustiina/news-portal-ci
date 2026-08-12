<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) . ' - TeknoPortal' : 'TeknoPortal' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f1115;
            --ink-light: #1a1d24;
            --accent: #ff5a1f;
            --accent-dark: #e04812;
            --accent-glow: rgba(255, 90, 31, 0.3);
            --surface: #f9fafc;
            --card-bg: #ffffff;
            --text-main: #2b303b;
            --text-muted: #6b7280;
        }

        body {
            background-color: var(--surface);
            background-image:
                radial-gradient(at 10% 0%, rgba(255, 90, 31, 0.08) 0px, transparent 50%),
                radial-gradient(at 90% 10%, rgba(37, 99, 235, 0.05) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(255, 90, 31, 0.05) 0px, transparent 50%);
            background-attachment: fixed;
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .navbar-brand {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            color: var(--ink);
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: 0.5px;
            color: var(--ink) !important;
        }

        .navbar-brand span {
            color: var(--accent);
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 1.2rem !important;
            color: rgba(0, 0, 0, 0.6) !important;
            transition: color 0.2s ease;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--accent) !important;
        }

        /* Modern Buttons */
        .btn-accent {
            background: linear-gradient(135deg, var(--accent), #ff7a45);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            box-shadow: 0 4px 12px var(--accent-glow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--accent-glow);
            color: #fff;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--ink), var(--ink-light));
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(15, 17, 21, 0.15);
            position: relative;
            overflow: hidden;
            margin-top: 1rem;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0.5;
            pointer-events: none;
        }

        /* Article Cards */
        .article-card {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.8) !important;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
        }

        .article-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        /* Image */
        .article-img-wrapper {
            overflow: hidden;
            position: relative;
        }

        .article-img-wrapper img {
            object-fit: cover;
            height: 240px;
            width: 100%;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .article-card:hover .article-img-wrapper img {
            transform: scale(1.05);
        }

        .article-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-main);
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 16px;
            margin: 2rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5) !important;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Modern Badges */
        .badge-category {
            background: rgba(255, 90, 31, 0.1);
            color: var(--accent-dark);
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 0.4rem 1rem;
            border-radius: 50px;
        }

        /* Pagination */
        .pagination {
            gap: 0.5rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .pagination .page-item .page-link {
            border: none;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--text-main);
            background: rgba(0, 0, 0, 0.03);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--accent), #ff7a45);
            color: #fff;
            box-shadow: 0 4px 16px var(--accent-glow);
        }

        .pagination .page-item .page-link:hover:not(.active) {
            background: rgba(255, 90, 31, 0.1);
            color: var(--accent);
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background: linear-gradient(180deg, var(--ink), var(--ink-light));
            color: rgba(255, 255, 255, 0.7);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 4rem 0;
            margin-top: 5rem;
        }

        .hero-img {
            height: 400px;
            object-fit: cover;
        }

        .hero-overlay {
            background: rgba(0, 0, 0, 0.4);
        }

        /* Responsive Tweaks */
        @media (max-width: 768px) {
            .hero {
                padding: 2rem 1rem !important;
                border-radius: 0;
            }

            .article-card:hover {
                transform: none;
            }

            .article-img-wrapper img {
                height: 180px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>"><i class="fa-solid fa-microchip"></i> Tekno<span>Portal</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item me-lg-2">
                        <form class="d-flex" role="search" action="<?= base_url('article') ?>" method="get">
                            <div class="input-group">
                                <input type="search" name="keyword" class="form-control"
                                    placeholder="Cari artikel..."
                                    value="<?= esc($_GET['keyword'] ?? '') ?>"
                                    style="border-radius: 50px 0 0 50px; min-width: 180px;">
                                <button class="btn btn-accent" type="submit" style="border-radius: 0 50px 50px 0;">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </div>
                        </form>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('article') ?>">Article</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>"><i class="fa-solid fa-user-shield"></i> Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> TeknoPortal. Portal informasi teknologi.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center my-4">
    <div class="col-lg-10 col-xl-8">
        <div class="card">
            <div class="card-body p-5">
                <h1 class="h3 mb-4 fw-bold">Tentang <span style="color: var(--accent);">TeknoPortal</span></h1>
                <div class="fs-5 text-muted mb-4" style="line-height: 1.8;">
                    <p>
                        TeknoPortal adalah portal informasi seputar dunia teknologi, mulai dari gadget, software,
                        internet, startup, hingga perkembangan kecerdasan buatan. Website ini dibuat untuk memenuhi tugas UAS Pemrograman Web menggunakan framework <strong>CodeIgniter 4</strong> dengan konsep
                        <strong>MVC (Model-View-Controller)</strong>.
                    </p>
                    <p>
                        Website terdiri dari dua sisi utama:
                    </p>
                    <ul class="mb-0">
                        <li class="mb-2"><strong>Halaman Admin (Backend)</strong>, tempat admin mengelola kategori dan artikel.</li>
                        <li><strong>Halaman Pengunjung (Frontend)</strong>, tempat pembaca menelusuri dan membaca artikel terbaru.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
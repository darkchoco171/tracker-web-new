<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Laporan Produktivitas</li>
        </ol>
    </div>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="m-0 fw-bold"><i class="bi bi-clipboard-data text-primary"></i> Daftar Laporan</h2>
                            <a href="<?= base_url('report/create') ?>" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-plus-lg"></i> Generate Laporan
                            </a>
                        </div>

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success border-0 shadow-sm mb-4"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>

                        <hr class="my-4" style="opacity: 0.1;">

                        <div class="row g-4">
                            <?php if (empty($reports)): ?>
                                <div class="col-12 text-center py-5">
                                    <img src="Assets/img/report.png" width="100" style="opacity: 0.5;">
                                    <h4 class="text-muted mt-3">Belum ada laporan untuk saat ini.</h4>
                                    <p class="text-secondary">Mulai pantau produktivitas dengan membuat laporan baru!</p>
                                </div>
                            <?php else: foreach ($reports as $r): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="task-card h-100 p-4 border rounded-4 shadow-sm position-relative">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="badge rounded-pill bg-info">
                                                <?= esc($r['report_type'] ?? 'General') ?>
                                            </span>
                                            <span class="text-muted small">#<?= $r['report_id'] ?></span>
                                        </div>

                                        <h4 class="fw-bold mb-2 text-dark"><?= esc($r['title']) ?></h4>
                                        <p class="text-secondary small mb-3">Periode: <?= esc($r['period']) ?></p>

                                        <div class="task-info mb-4">
                                            <div class="mb-1 text-muted small"><i class="bi bi-file-earmark-pdf me-2"></i> <?= esc($r['file_name']) ?></div>
                                            <div class="text-muted small"><i class="bi bi-calendar-check me-2"></i> Dibuat: <?= date('d M Y', strtotime($r['created_at'])) ?></div>
                                        </div>

                                        <div class="d-flex flex-column gap-2 pt-3 border-top">
                                            <a href="<?= base_url('report/view/' . $r['report_id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill w-100">
                                                <i class="bi bi-eye me-1"></i> Lihat Detail
                                            </a>
                                            <div class="d-flex gap-2">
                                                <a href="<?= base_url('report/download-pdf/' . $r['report_id']) ?>" class="btn btn-sm btn-danger flex-grow-1 rounded-pill">
                                                    <i class="bi bi-download me-1"></i> PDF
                                                </a>
                                                <a href="<?= base_url('report/delete/' . $r['report_id']) ?>" class="btn btn-sm btn-light rounded-circle shadow-sm" onclick="return confirm('Hapus laporan ini?')">
                                                    <i class="bi bi-trash text-danger"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .task-card { background: #ffffff; transition: all 0.3s ease; border: 1px solid #f0f0f0 !important; }
    .task-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; border-color: #0d6efd !important; }
    .rounded-4 { border-radius: 1.25rem !important; }
</style>

<?= view('Backend/Template/footer') ?>
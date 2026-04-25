<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Report</li>
        </ol>
    </div>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="m-0 fw-bold"><i class="bi bi-clipboard-data text-primary"></i> Daftar Report</h2>
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('report/task-history') ?>" class="btn btn-outline-primary rounded-pill">
                                    <i class="bi bi-clock-history"></i> Riwayat Tugas
                                </a>
                                <a href="<?= base_url('report/create') ?>" class="btn btn-primary rounded-pill px-4">
                                    <i class="bi bi-plus-lg"></i> Generate Report
                                </a>
                            </div>
                        </div>

                        <hr class="my-4" style="opacity: 0.1;">

                        <div class="row g-4">
                            <?php if (empty($reports)): ?>
                                <div class="col-12 text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" style="opacity: 0.5;">
                                    <h4 class="text-muted mt-3">Belum ada report untuk saat ini.</h4>
                                    <p class="text-secondary">Mulai pantau produktivitas dengan membuat laporan baru!</p>
                                </div>
                            <?php else: foreach ($reports as $r): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="report-card h-100 p-4 border rounded-4 shadow-sm">
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="badge rounded-pill bg-light text-primary border">
                                                <?= esc($r['report_type'] ?? 'General') ?>
                                            </span>
                                            <small class="text-muted">#<?= $r['report_id'] ?></small>
                                        </div>
                                        <h4 class="fw-bold mb-1 text-dark"><?= esc($r['title']) ?></h4>
                                        <p class="text-secondary small mb-3">Periode: <?= esc($r['period']) ?></p>
                                        
                                        <div class="d-flex gap-2 pt-3 border-top">
                                            <a href="<?= base_url('report/view/'.$r['report_id']) ?>" class="btn btn-sm btn-info flex-grow-1 rounded-pill text-white">Lihat</a>
                                            <a href="<?= base_url('report/download-pdf/'.$r['report_id']) ?>" class="btn btn-sm btn-danger rounded-circle shadow-sm"><i class="bi bi-file-pdf"></i></a>
                                            <a href="<?= base_url('report/delete/'.$r['report_id']) ?>" class="btn btn-sm btn-light rounded-circle shadow-sm" onclick="return confirm('Hapus?')"><i class="bi bi-trash text-danger"></i></a>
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
    .report-card { background: #fff; transition: 0.3s; border: 1px solid #f0f0f0 !important; }
    .report-card:hover { transform: translateY(-5px); border-color: #0d6efd !important; }
    .rounded-4 { border-radius: 1.25rem !important; }
</style>

<?= view('Backend/Template/footer') ?>
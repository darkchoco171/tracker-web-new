<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('report') ?>">Laporan</a></li>
            <li class="active">Detail Laporan</li>
        </ol>
    </div>

    <div class="container-fluid py-4">
        <div class="card shadow-sm border-0" style="border-radius: 15px; background: #ffffff;">
            <div class="card-body p-4">
                
                <div class="d-flex justify-content-between align-items-center mb-5 px-4">
                    <h2 class="m-0 fw-bold">
                        <i class="bi bi-file-earmark-bar-graph text-success"></i> 
                        <?= esc($report['title'] ?? 'Detail Laporan') ?>
                    </h2>
                    <a href="<?= base_url('report/download-pdf/' . $report['report_id']) ?>" class="btn btn-danger rounded-pill px-5 py-2" target="_blank">
                        <i class="bi bi-file-pdf"></i> Download PDF
                    </a>
                </div>
                
                <hr class="my-4" style="opacity: 0.1;">

                <div class="row g-5"> 
                    
                    <div class="col-md-5"> 
                        <div class="card border-0 shadow-sm" style="border-radius: 20px; background: #fdfdfd; border: 1px solid #e2e8f0 !important; min-height: 450px;">
                            <div class="card-body" style="padding: 4rem 5rem;"> 
                                <h3 class="fw-bold mb-5 text-dark" style="border-bottom: 2px solid #f1f5f9; padding-bottom: 15px;">
                                    Informasi Laporan
                                </h3>
                                
                                <div class="mb-5 d-flex flex-column">
                                    <label class="text-muted mb-2" style="font-size: 1.1rem; letter-spacing: 1px;">Jenis Laporan</label>
                                    <div>
                                        <span class="badge bg-primary px-4 py-2" style="font-size: 1rem; border-radius: 10px;">
                                            <?= esc($report['report_type'] ?? '-') ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="mb-5 d-flex flex-column">
                                    <label class="text-muted mb-2" style="font-size: 1.1rem; letter-spacing: 1px;">Periode</label>
                                    <span class="fw-bold text-dark" style="font-size: 1.5rem;"><?= esc($report['period'] ?? '-') ?></span>
                                </div>
                                
                                <div class="mb-0 d-flex flex-column">
                                    <label class="text-muted mb-2" style="font-size: 1.1rem; letter-spacing: 1px;">Tanggal Pembuatan</label>
                                    <span class="text-secondary" style="font-size: 1.2rem;">
                                        <i class="bi bi-calendar3 me-2"></i>
                                        <?= isset($report['created_at']) ? date('d F Y, H:i', strtotime($report['created_at'])) : '-' ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <h3 class="fw-bold mb-5 text-dark px-2">Ringkasan Statistik</h3>
                        <?php 
                        $content = isset($report['content']) ? json_decode($report['content'], true) : [];
                        if (!empty($content['statistics'])): ?>
                            <div class="row g-4">
                                <div class="col-6">
                                    <div class="p-5 border-0 rounded-4 bg-white shadow-sm text-center" style="border: 1px solid #f1f5f9 !important;">
                                        <div class="display-4 fw-bold text-primary mb-2"><?= $content['statistics']['total'] ?? 0 ?></div>
                                        <div class="h4 text-muted font-weight-normal">Total Tugas</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-5 border-0 rounded-4 bg-white shadow-sm text-center" style="border: 1px solid #f1f5f9 !important;">
                                        <div class="display-4 fw-bold text-success mb-2"><?= $content['statistics']['completed'] ?? 0 ?></div>
                                        <div class="h4 text-muted font-weight-normal">Selesai</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-5 border-0 rounded-4 bg-white shadow-sm text-center" style="border: 1px solid #f1f5f9 !important;">
                                        <div class="display-4 fw-bold text-warning mb-2"><?= $content['statistics']['pending'] ?? 0 ?></div>
                                        <div class="h4 text-muted font-weight-normal">Pending</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-5 border-0 rounded-4 bg-white shadow-sm text-center" style="border: 1px solid #f1f5f9 !important;">
                                        <div class="display-4 fw-bold text-info mb-2"><?= $content['statistics']['completion_rate'] ?? 0 ?>%</div>
                                        <div class="h4 text-muted font-weight-normal">Penyelesaian</div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-5 border-top pt-4 px-4">
                    <a href="<?= base_url('report') ?>" class="btn btn-light rounded-pill px-5 py-3 border shadow-sm">
                        <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .rounded-4 { border-radius: 2rem !important; }
    .main { background: #f8fafc; }
    .display-4 { font-size: 3.5rem; }
</style>

<?= view('Backend/Template/footer') ?>
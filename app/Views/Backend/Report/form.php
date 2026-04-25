<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('report') ?>">Report</a></li>
            <li class="active">Generate</li>
        </ol>
    </div>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <h2 class="card-title mb-4 fw-bold">
                            <i class="bi bi-clipboard-plus text-primary"></i> <?= isset($report) ? 'Edit' : 'Generate' ?> Report
                        </h2>

                        <form method="post" action="<?= isset($report) ? base_url('report/update/'.($report['report_id'] ?? '')) : base_url('report/store') ?>">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Report *</label>
                                <input type="text" class="form-control" name="title" value="<?= isset($report) ? esc($report['title']) : '' ?>" placeholder="Contoh: Laporan Mingguan Juni" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Jenis Laporan</label>
                                    <select class="form-control" name="report_type">
                                        <option value="task_history" <?= (isset($report) && $report['report_type'] == 'task_history') ? 'selected' : '' ?>>Riwayat Tugas</option>
                                        <option value="productivity" <?= (isset($report) && $report['report_type'] == 'productivity') ? 'selected' : '' ?>>Produktivitas</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Periode</label>
                                    <input type="text" class="form-control" name="period" value="<?= isset($report) ? esc($report['period']) : date('F Y') ?>" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Nama File PDF</label>
                                <input type="text" class="form-control" name="file_name" value="<?= isset($report) ? esc($report['file_name']) : 'Report_'.date('Ymd') ?>" placeholder="Tanpa .pdf" required>
                            </div>

                            <div class="d-flex gap-2 pt-3 border-top">
                                <button type="submit" class="btn btn-success rounded-pill px-4">
                                    <i class="bi bi-gear-wide-connected"></i> Generate Sekarang
                                </button>
                                <a href="<?= base_url('report') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('Backend/Template/footer') ?>
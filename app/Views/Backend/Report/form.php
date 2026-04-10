<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-clipboard-data"></i> <?= isset($report) ? 'Edit' : 'Generate' ?> Report</h2>
                        <?php if (isset($report) && !empty($report['report_id'])): ?>
                            <a href="<?= base_url('report/download-pdf/' . $report['report_id']) ?>" class="btn btn-info mb-3" target="_blank">
                                <i class="bi bi-download"></i> Download PDF
                            </a>
                        <?php endif; ?>
                        <form method="post" action="<?= isset($report) ? base_url('report/update/'.($report['report_id'] ?? '')) : base_url('report/store') ?>">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Report</label>
                                <input type="text" class="form-control" id="title" name="title" value="<?= isset($report) ? esc($report['title']) : '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="report_type" class="form-label">Jenis Report</label>
                                <select class="form-control" id="report_type" name="report_type" required>
                                    <option value="task_history" <?= (isset($report) && $report['report_type'] == 'task_history') ? 'selected' : '' ?>>Riwayat Tugas</option>
                                    <option value="statistics" <?= (isset($report) && $report['report_type'] == 'statistics') ? 'selected' : '' ?>>Statistik</option>
                                    <option value="productivity" <?= (isset($report) && $report['report_type'] == 'productivity') ? 'selected' : '' ?>>Produktivitas</option>
                                    <option value="custom" <?= (isset($report) && $report['report_type'] == 'custom') ? 'selected' : '' ?>>Kustom</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="period" class="form-label">Periode</label>
                                <input type="text" class="form-control" id="period" name="period" value="<?= isset($report) ? esc($report['period']) : '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="file_name" class="form-label">Nama File</label>
                                <input type="text" class="form-control" id="file_name" name="file_name" value="<?= isset($report) ? esc($report['file_name']) : '' ?>" required>
                            </div>
                            <a href="<?= base_url('report') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Generate</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('Backend/Template/footer') ?> 
<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-clipboard-data"></i> Daftar Report</h2>
                        <a href="/report/create" class="btn btn-primary mb-3<?php if (!session('user_id')) echo ' btn-guest-login'; ?>"><i class="bi bi-plus-circle"></i> Generate Report</a>
                        <hr>
                        <div class="row">
                            <?php if (!empty($reports)): foreach ($reports as $r): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="report-card mb-3">
                                        <div class="report-title mb-1">
                                            <strong><?= esc($r['title'] ?? 'Report ' . $r['report_id']) ?></strong>
                                        </div>
                                        <div class="report-meta">Periode: <?= esc($r['period']) ?></div>
                                        <div class="report-meta">Jenis: <?= esc($r['report_type'] ?? 'task_history') ?></div>
                                        <div class="report-meta">File: <b><?= esc($r['file_name'] ?? 'report_' . $r['report_id']) ?></b></div>
                                        <div class="report-meta">Dibuat: <b><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></b></div>
                                        <?php if (session('user_id')): ?>
                                        <div class="report-actions mt-3">
                                            <div class="btn-group-vertical w-100" role="group">
                                                <div class="btn-group mb-1" role="group">
                                                    <a href="/report/download-pdf/<?= $r['report_id'] ?? 0 ?>" class="btn btn-sm btn-danger" title="Download PDF">
                                                        <i class="bi bi-file-pdf"></i> PDF
                                                    </a>
                                                    <a href="/report/download-excel/<?= $r['report_id'] ?? 0 ?>" class="btn btn-sm btn-success" title="Download Excel">
                                                        <i class="bi bi-file-excel"></i> Excel
                                                    </a>
                                                </div>
                                                <div class="btn-group" role="group">
                                                    <a href="/report/edit/<?= $r['report_id'] ?? 0 ?>" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="bi bi-pencil-square"></i> Edit
                                                    </a>
                                                    <a href="/report/delete/<?= $r['report_id'] ?? 0 ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus report?')" title="Hapus">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; else: ?>
                                <div class="col-12 text-center text-muted">Belum ada report.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.report-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    background: #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.report-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.report-title {
    font-size: 16px;
    color: #333;
    margin-bottom: 8px;
}

.report-meta {
    font-size: 12px;
    color: #666;
    margin-bottom: 4px;
}

.report-actions .btn-group {
    width: 100%;
}

.report-actions .btn {
    flex: 1;
    font-size: 11px;
    padding: 4px 8px;
}
</style>
<script>
$(document).ready(function() {
    $('#reportTable').DataTable();
    <?php if (!session('user_id')): ?>
    $('.btn-guest-login').click(function(e) {
        e.preventDefault();
        window.location.href = '/auth/login';
    });
    <?php endif; ?>
});
</script>
<?= view('Backend/Template/footer') ?> 
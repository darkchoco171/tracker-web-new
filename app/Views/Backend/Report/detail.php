<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('report') ?>">Report</a></li>
            <li class="active">Detail Report</li>
        </ol>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <h2 class="page-header"><i class="bi bi-clipboard-data"></i> Detail Report</h2>
            <?php if (isset($report) && !empty($report['report_id'])): ?>
                <a href="<?= base_url('report/download-pdf/' . $report['report_id']) ?>" class="btn btn-info mb-3" target="_blank">
                    <i class="bi bi-download"></i> Download PDF
                </a>
            <?php endif; ?>
            <div class="card mb-4">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Judul Report</dt>
                        <dd class="col-sm-9"><?= esc($report['title'] ?? '-') ?></dd>
                        <dt class="col-sm-3">Jenis Report</dt>
                        <dd class="col-sm-9"><?= esc($report['report_type'] ?? '-') ?></dd>
                        <dt class="col-sm-3">Periode</dt>
                        <dd class="col-sm-9"><?= esc($report['period'] ?? '-') ?></dd>
                        <dt class="col-sm-3">Nama File</dt>
                        <dd class="col-sm-9"><?= esc($report['file_name'] ?? '-') ?></dd>
                        <dt class="col-sm-3">Tanggal Dibuat</dt>
                        <dd class="col-sm-9"><?= isset($report['created_at']) ? date('d/m/Y H:i', strtotime($report['created_at'])) : '-' ?></dd>
                    </dl>
                    <?php 
                    // Tampilkan statistik dan daftar tugas jika ada
                    $content = isset($report['content']) ? json_decode($report['content'], true) : [];
                    if (!empty($content['statistics'])): ?>
                        <h5>Statistik Tugas</h5>
                        <ul>
                            <li>Total: <?= $content['statistics']['total'] ?? 0 ?></li>
                            <li>Selesai: <?= $content['statistics']['completed'] ?? 0 ?></li>
                            <li>Pending: <?= $content['statistics']['pending'] ?? 0 ?></li>
                            <li>Completion Rate: <?= $content['statistics']['completion_rate'] ?? 0 ?>%</li>
                        </ul>
                    <?php endif; ?>
                    <?php if (!empty($content['completed_tasks'])): ?>
                        <h5>Daftar Tugas Selesai</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Prioritas</th>
                                        <th>Deadline</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($content['completed_tasks'] as $i => $task): ?>
                                        <tr>
                                            <td><?= $i+1 ?></td>
                                            <td><?= esc($task['title'] ?? '-') ?></td>
                                            <td><?= esc($task['category'] ?? '-') ?></td>
                                            <td><?= esc(ucfirst($task['priority'] ?? '-')) ?></td>
                                            <td><?= isset($task['deadline']) ? date('d-m-Y H:i', strtotime($task['deadline'])) : '-' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <a href="<?= base_url('report') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>
<?php include APPPATH . 'Views/Backend/Template/footer.php'; ?> 
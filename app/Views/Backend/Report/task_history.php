<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('report') ?>">Report</a></li>
            <li class="active">Riwayat Tugas</li>
        </ol>
    </div>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 bg-primary text-white" style="border-radius: 15px;">
                    <div class="card-body p-4 text-center">
                        <div class="h1 fw-bold mb-0"><?= $taskStats['total'] ?></div>
                        <div class="small">Total Tugas</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 bg-success text-white" style="border-radius: 15px;">
                    <div class="card-body p-4 text-center">
                        <div class="h1 fw-bold mb-0"><?= $taskStats['completed'] ?></div>
                        <div class="small">Tugas Selesai</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 bg-info text-white" style="border-radius: 15px;">
                    <div class="card-body p-4 text-center">
                        <div class="h1 fw-bold mb-0"><?= $taskStats['total'] > 0 ? round(($taskStats['completed'] / $taskStats['total']) * 100) : 0 ?>%</div>
                        <div class="small">Tingkat Penyelesaian</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="m-0 fw-bold"><i class="bi bi-clock-history text-success"></i> Tugas yang Selesai</h2>
                    <a href="<?= base_url('report') ?>" class="btn btn-light rounded-pill px-4">Kembali</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="text-muted small">
                                <th>JUDUL TUGAS</th>
                                <th>KATEGORI</th>
                                <th>DEADLINE</th>
                                <th>TGL SELESAI</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($completedTasks)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada tugas selesai.</td></tr>
                            <?php else: foreach ($completedTasks as $task): ?>
                                <tr>
                                    <td class="fw-bold text-dark"><?= esc($task['title']) ?></td>
                                    <td><span class="badge bg-light text-secondary border"><?= esc($task['category']) ?></span></td>
                                    <td><small class="text-muted"><?= date('d M Y', strtotime($task['deadline'])) ?></small></td>
                                    <td><small class="text-success fw-bold"><?= date('d M Y H:i', strtotime($task['completed_at'])) ?></small></td>
                                    <td><span class="text-success"><i class="bi bi-patch-check-fill"></i> Selesai</span></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('Backend/Template/footer') ?>
<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('report') ?>">Report</a></li>
            <li class="active">Riwayat Tugas</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Riwayat Tugas Selesai</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xs-12 col-md-6 col-lg-3">
            <div class="panel panel-blue panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-list-task fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $taskStats['total'] ?></div>
                        <div class="text-muted">Total Tugas</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-lg-3">
            <div class="panel panel-green panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-check-circle fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $taskStats['completed'] ?></div>
                        <div class="text-muted">Tugas Selesai</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-lg-3">
            <div class="panel panel-yellow panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-clock fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $taskStats['pending'] ?></div>
                        <div class="text-muted">Tugas Pending</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-lg-3">
            <div class="panel panel-red panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-percent fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $taskStats['completion_rate'] ?>%</div>
                        <div class="text-muted">Tingkat Penyelesaian</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Completed Tasks Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-check-circle"></i> Daftar Tugas yang Sudah Selesai
                </div>
                <div class="panel-body">
                    <?php if (empty($completedTasks)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada tugas yang selesai.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Tugas</th>
                                        <th>Kategori</th>
                                        <th>Prioritas</th>
                                        <th>Deadline</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($completedTasks as $task): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $task['title'] ?></td>
                                            <td>
                                                <span class="label label-info"><?= $task['category'] ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                $priorityClass = '';
                                                switch ($task['priority']) {
                                                    case 'High':
                                                        $priorityClass = 'label-danger';
                                                        break;
                                                    case 'Medium':
                                                        $priorityClass = 'label-warning';
                                                        break;
                                                    case 'Low':
                                                        $priorityClass = 'label-success';
                                                        break;
                                                }
                                                ?>
                                                <span class="label <?= $priorityClass ?>"><?= $task['priority'] ?></span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($task['deadline'])) ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($task['created_at'])) ?></td>
                                            <td>
                                                <span class="label label-success">
                                                    <i class="bi bi-check-circle"></i> Selesai
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-lg-12">
            <a href="<?= base_url('report/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Buat Laporan Baru
            </a>
            <a href="<?= base_url('task') ?>" class="btn btn-info">
                <i class="bi bi-list-task"></i> Lihat Semua Tugas
            </a>
            <a href="<?= base_url('report') ?>" class="btn btn-default">
                <i class="bi bi-arrow-left"></i> Kembali ke Report
            </a>
        </div>
    </div>
</div>

<?php include APPPATH . 'Views/Backend/Template/footer.php'; ?> 
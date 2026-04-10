<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Admin Dashboard</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Admin Dashboard</h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xs-12 col-md-6 col-lg-2">
            <div class="panel panel-blue panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-people fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $total_members ?></div>
                        <div class="text-muted">Total Member</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-lg-2">
            <div class="panel panel-green panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-list-task fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $total_tasks ?></div>
                        <div class="text-muted">Total Tugas</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-lg-2">
            <div class="panel panel-yellow panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-alarm fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $total_pomodoros ?></div>
                        <div class="text-muted">Total Pomodoro</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-lg-2">
            <div class="panel panel-red panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-bell fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $total_reminders ?></div>
                        <div class="text-muted">Total Reminder</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-lg-2">
            <div class="panel panel-info panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-clipboard-data fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $total_reports ?></div>
                        <div class="text-muted">Total Report</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-6 col-lg-2">
            <div class="panel panel-warning panel-widget">
                <div class="row no-padding">
                    <div class="col-sm-3 col-lg-5 widget-left">
                        <i class="bi bi-stopwatch fa-3x"></i>
                    </div>
                    <div class="col-sm-9 col-lg-7 widget-right">
                        <div class="large"><?= $total_timers ?></div>
                        <div class="text-muted">Total Timer</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Tables -->
    <div class="row">
        <!-- Recent Members -->
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-people"></i> Member Terbaru
                    <div class="pull-right">
                        <a href="<?= base_url('admin/members') ?>" class="btn btn-xs btn-primary">Lihat Semua</a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($recent_members)): ?>
                        <p class="text-muted">Belum ada member terdaftar.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Tanggal Daftar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_members as $member): ?>
                                        <tr>
                                            <td><?= $member['fullname'] ?></td>
                                            <td><?= $member['username'] ?></td>
                                            <td><span class="label label-info"><?= ucfirst($member['role']) ?></span></td>
                                            <td><?= date('d/m/Y', strtotime($member['created_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Tasks -->
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-list-task"></i> Tugas Terbaru
                    <div class="pull-right">
                        <a href="<?= base_url('admin/tasks') ?>" class="btn btn-xs btn-primary">Lihat Semua</a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($recent_tasks)): ?>
                        <p class="text-muted">Belum ada tugas dibuat.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Prioritas</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_tasks as $task): ?>
                                        <tr>
                                            <td><?= $task['title'] ?></td>
                                            <td><?= $task['category'] ?></td>
                                            <td>
                                                <?php
                                                $priorityClass = '';
                                                switch ($task['priority']) {
                                                    case 'High': $priorityClass = 'label-danger'; break;
                                                    case 'Medium': $priorityClass = 'label-warning'; break;
                                                    case 'Low': $priorityClass = 'label-success'; break;
                                                }
                                                ?>
                                                <span class="label <?= $priorityClass ?>"><?= $task['priority'] ?></span>
                                            </td>
                                            <td>
                                                <?php if ($task['completed']): ?>
                                                    <span class="label label-success">Selesai</span>
                                                <?php else: ?>
                                                    <span class="label label-warning">Pending</span>
                                                <?php endif; ?>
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

    <div class="row">
        <!-- Recent Pomodoros -->
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-alarm"></i> Pomodoro Terbaru
                    <div class="pull-right">
                        <a href="<?= base_url('admin/pomodoros') ?>" class="btn btn-xs btn-primary">Lihat Semua</a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($recent_pomodoros)): ?>
                        <p class="text-muted">Belum ada sesi pomodoro.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Judul</th>
                                        <th>Durasi</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_pomodoros as $pomodoro): ?>
                                        <tr>
                                            <td><?= $pomodoro['title'] ?></td>
                                            <td><?= $pomodoro['duration'] ?> menit</td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                switch ($pomodoro['status']) {
                                                    case 'completed': $statusClass = 'label-success'; break;
                                                    case 'in_progress': $statusClass = 'label-primary'; break;
                                                    case 'paused': $statusClass = 'label-warning'; break;
                                                    default: $statusClass = 'label-default'; break;
                                                }
                                                ?>
                                                <span class="label <?= $statusClass ?>"><?= ucfirst($pomodoro['status']) ?></span>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($pomodoro['created_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Reports -->
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-clipboard-data"></i> Report Terbaru
                    <div class="pull-right">
                        <a href="<?= base_url('admin/reports') ?>" class="btn btn-xs btn-primary">Lihat Semua</a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($recent_reports)): ?>
                        <p class="text-muted">Belum ada report dibuat.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Judul</th>
                                        <th>Tipe</th>
                                        <th>Periode</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_reports as $report): ?>
                                        <tr>
                                            <td><?= $report['title'] ?></td>
                                            <td><?= $report['report_type'] ?></td>
                                            <td><?= $report['period'] ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($report['created_at'])) ?></td>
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
</div>

<?php include APPPATH . 'Views/Backend/Template/footer.php'; ?> 
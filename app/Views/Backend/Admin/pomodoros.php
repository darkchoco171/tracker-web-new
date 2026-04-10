<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('admin') ?>">Admin</a></li>
            <li class="active">Semua Pomodoro</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Semua Sesi Pomodoro Member</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-alarm"></i> Daftar Semua Sesi Pomodoro
                    <div class="pull-right">
                        <a href="<?= base_url('admin') ?>" class="btn btn-default btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($pomodoros)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada sesi pomodoro yang dibuat oleh member.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Member</th>
                                        <th>Judul Sesi</th>
                                        <th>Durasi Fokus</th>
                                        <th>Durasi Istirahat</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($pomodoros as $pomodoro): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <strong><?= $pomodoro['member_name'] ?? 'Unknown' ?></strong>
                                                <br><small class="text-muted"><?= $pomodoro['user_id'] ?></small>
                                            </td>
                                            <td><?= $pomodoro['title'] ?></td>
                                            <td><?= $pomodoro['duration'] ?> menit</td>
                                            <td><?= $pomodoro['break_duration'] ?> menit</td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                $statusText = '';
                                                switch ($pomodoro['status']) {
                                                    case 'pending':
                                                        $statusClass = 'label-default';
                                                        $statusText = 'Siap';
                                                        break;
                                                    case 'in_progress':
                                                        $statusClass = 'label-success';
                                                        $statusText = 'Berjalan';
                                                        break;
                                                    case 'paused':
                                                        $statusClass = 'label-warning';
                                                        $statusText = 'Jeda';
                                                        break;
                                                    case 'completed':
                                                        $statusClass = 'label-info';
                                                        $statusText = 'Selesai';
                                                        break;
                                                }
                                                ?>
                                                <span class="label <?= $statusClass ?>"><?= $statusText ?></span>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($pomodoro['created_at'])) ?></td>
                                            <td>
                                                <a href="<?= base_url('admin/pomodoros/delete/' . $pomodoro['pomodoro_id']) ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Yakin ingin menghapus sesi pomodoro ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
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
</div>

<?php include APPPATH . 'Views/Backend/Template/footer.php'; ?> 
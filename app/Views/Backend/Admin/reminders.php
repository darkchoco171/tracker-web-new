<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('admin') ?>">Admin</a></li>
            <li class="active">Semua Reminder</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Semua Reminder Member</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-bell"></i> Daftar Semua Reminder
                    <div class="pull-right">
                        <a href="<?= base_url('admin') ?>" class="btn btn-default btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($reminders)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada reminder yang dibuat oleh member.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Member</th>
                                        <th>Judul</th>
                                        <th>Pesan</th>
                                        <th>Tanggal Reminder</th>
                                        <th>Waktu</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($reminders as $reminder): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <strong><?= $reminder['member_name'] ?? 'Unknown' ?></strong>
                                                <br><small class="text-muted"><?= $reminder['user_id'] ?></small>
                                            </td>
                                            <td><?= $reminder['title'] ?></td>
                                            <td><?= $reminder['message'] ?? 'Tidak ada pesan' ?></td>
                                            <td><?= date('d/m/Y', strtotime($reminder['reminder_date'])) ?></td>
                                            <td><?= $reminder['reminder_time'] ?></td>
                                            <td>
                                                <?php
                                                $now = new DateTime();
                                                $reminderDateTime = new DateTime($reminder['reminder_date'] . ' ' . $reminder['reminder_time']);
                                                
                                                if ($reminder['is_sent']) {
                                                    echo '<span class="label label-success"><i class="bi bi-check-circle"></i> Terkirim</span>';
                                                } elseif ($reminderDateTime < $now) {
                                                    echo '<span class="label label-danger"><i class="bi bi-exclamation-circle"></i> Terlewat</span>';
                                                } else {
                                                    echo '<span class="label label-warning"><i class="bi bi-clock"></i> Menunggu</span>';
                                                }
                                                ?>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($reminder['created_at'])) ?></td>
                                            <td>
                                                <a href="<?= base_url('admin/reminders/delete/' . $reminder['reminder_id']) ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Yakin ingin menghapus reminder ini?')">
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
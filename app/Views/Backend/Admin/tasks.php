<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('admin') ?>">Admin</a></li>
            <li class="active">Semua Tugas</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Semua Tugas Member</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-list-task"></i> Daftar Semua Tugas
                    <div class="pull-right">
                        <a href="<?= base_url('admin') ?>" class="btn btn-default btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($tasks)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada tugas yang dibuat oleh member.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Member</th>
                                        <th>Judul Tugas</th>
                                        <th>Kategori</th>
                                        <th>Prioritas</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($tasks as $task): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <strong><?= $task['member_name'] ?? 'Unknown' ?></strong>
                                                <br><small class="text-muted"><?= $task['user_id'] ?></small>
                                            </td>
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
                                            <td>
                                                <?php if ($task['completed']): ?>
                                                    <span class="label label-success">
                                                        <i class="bi bi-check-circle"></i> Selesai
                                                    </span>
                                                <?php else: ?>
                                                    <span class="label label-warning">
                                                        <i class="bi bi-clock"></i> Pending
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($task['created_at'])) ?></td>
                                            <td>
                                                <a href="<?= base_url('admin/tasks/delete/' . $task['task_id']) ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Yakin ingin menghapus tugas ini?')">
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
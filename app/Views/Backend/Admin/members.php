<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('admin') ?>">Admin</a></li>
            <li class="active">Kelola Member</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Kelola Member</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-person-badge"></i> Daftar Semua Member
                    <div class="pull-right">
                        <a href="<?= base_url('admin') ?>" class="btn btn-default btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($members)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada member terdaftar.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>User ID</th>
                                        <th>Nama Lengkap</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Total Tugas</th>
                                        <th>Total Pomodoro</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($members as $member): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <code><?= $member['user_id'] ?></code>
                                            </td>
                                            <td>
                                                <strong><?= $member['fullname'] ?></strong>
                                            </td>
                                            <td><?= $member['username'] ?></td>
                                            <td><?= $member['email'] ?></td>
                                            <td>
                                                <?php
                                                $roleClass = '';
                                                switch ($member['role']) {
                                                    case 'admin':
                                                        $roleClass = 'label-danger';
                                                        break;
                                                    case 'member':
                                                        $roleClass = 'label-success';
                                                        break;
                                                    default:
                                                        $roleClass = 'label-default';
                                                        break;
                                                }
                                                ?>
                                                <span class="label <?= $roleClass ?>"><?= ucfirst($member['role']) ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary"><?= $member['total_tasks'] ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success"><?= $member['total_pomodoros'] ?></span>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($member['created_at'])) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('member/edit/' . $member['user_id']) ?>" 
                                                       class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </a>
                                                    <a href="<?= base_url('admin/members/delete/' . $member['user_id']) ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Yakin ingin menghapus member ini? Semua data member akan terhapus.')">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </a>
                                                </div>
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
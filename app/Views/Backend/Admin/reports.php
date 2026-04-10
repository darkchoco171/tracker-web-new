<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li><a href="<?= base_url('admin') ?>">Admin</a></li>
            <li class="active">Semua Report</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Semua Report Member</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-clipboard-data"></i> Daftar Semua Report
                    <div class="pull-right">
                        <a href="<?= base_url('admin') ?>" class="btn btn-default btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="panel-body">
                    <?php if (empty($reports)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada report yang dibuat oleh member.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Member</th>
                                        <th>Judul Report</th>
                                        <th>Tipe Report</th>
                                        <th>Periode</th>
                                        <th>Deskripsi</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($reports as $report): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <strong><?= $report['member_name'] ?? 'Unknown' ?></strong>
                                                <br><small class="text-muted"><?= $report['user_id'] ?></small>
                                            </td>
                                            <td><?= $report['title'] ?></td>
                                            <td>
                                                <span class="label label-info"><?= $report['report_type'] ?></span>
                                            </td>
                                            <td><?= $report['period'] ?></td>
                                            <td><?= substr($report['description'], 0, 100) . (strlen($report['description']) > 100 ? '...' : '') ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($report['created_at'])) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('report/view/' . ($report['report_id'] ?? '')) ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="bi bi-eye"></i> Lihat
                                                    </a>
                                                    <a href="<?= base_url('admin/reports/delete/' . ($report['report_id'] ?? '')) ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Yakin ingin menghapus report ini?')">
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
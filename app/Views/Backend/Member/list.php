<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-people"></i> Manajemen Member</h2>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <div class="table-responsive">
                            <table id="memberTable" class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Lengkap</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($members as $m): ?>
                                    <tr>
                                        <td><?= esc($m['fullname']) ?></td>
                                        <td><?= esc($m['username']) ?></td>
                                        <td><?= esc($m['email']) ?></td>
                                        <td><span class="badge bg-<?= $m['role']==='admin'?'primary':'secondary' ?> text-capitalize"><?= esc($m['role']) ?></span></td>
                                        <td>
                                            <a href="<?= base_url('member/edit/'.$m['user_id']) ?>" class="btn btn-sm btn-warning me-1" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                            <?php if ($m['role'] !== 'admin'): ?>
                                            <a href="<?= base_url('member/delete/'.$m['user_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus member?')" title="Hapus"><i class="bi bi-trash"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('#memberTable').DataTable();
});
</script>
<?= view('Backend/Template/footer') ?> 
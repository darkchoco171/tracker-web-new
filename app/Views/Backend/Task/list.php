<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-list-task"></i> Daftar Tugas</h2>
                        <a href="<?= base_url('task/create') ?>" class="btn btn-primary mb-3<?php if (!session('user_id')) echo ' btn-guest-login'; ?>">
                            <i class="bi bi-plus-circle"></i> Tambah Tugas
                        </a>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        <hr>
                        <div class="row">
                            <?php if (empty($tasks)): ?>
                                <div class="col-12 text-center text-muted py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                    <br><br>
                                    Belum ada tugas.
                                    <?php if (!session('user_id')): ?>
                                        <br><small>Silakan login untuk membuat tugas.</small>
                                    <?php endif; ?>
                                </div>
                            <?php else: foreach ($tasks as $t): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="task-card mb-3 p-3 border rounded">
                                        <div class="task-title mb-2">
                                            <strong><?= esc($t['title'] ?? '-') ?></strong>
                                        </div>
                                        <div class="task-meta mb-2 text-muted">
                                            <small><i class="bi bi-tag"></i> Kategori: <?= esc($t['category'] ?? '-') ?></small><br>
                                            <small><i class="bi bi-flag"></i> Prioritas: <span class="badge <?= ($t['priority'] ?? '') === 'high' ? 'bg-danger' : (($t['priority'] ?? '') === 'medium' ? 'bg-warning' : 'bg-success') ?> text-capitalize"> <?= ucfirst($t['priority'] ?? '-') ?> </span></small><br>
                                            <small><i class="bi bi-calendar"></i> Deadline: <?= isset($t['deadline']) ? date('d-m-Y H:i', strtotime($t['deadline'])) : '-' ?></small>
                                        </div>
                                        <div class="task-status mb-2">
                                            <?php
                                            $statusClass = '';
                                            $statusText = '';
                                            if (isset($t['completed']) && $t['completed']) {
                                                $statusClass = 'bg-success';
                                                $statusText = 'Selesai';
                                            } else {
                                                $statusClass = 'bg-warning text-dark';
                                                $statusText = 'Pending';
                                            }
                                            ?>
                                            <span class="badge <?= $statusClass ?>">Status: <?= $statusText ?></span>
                                        </div>
                                        <?php if (session('user_id')): ?>
                                        <div class="task-actions mt-3">
                                            <div class="btn-group" role="group">
                                                <?php if (!empty($t['task_id'])): ?>
                                                    <a href="<?= base_url('task/edit/' . $t['task_id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                                                    <?php if (isset($t['completed']) && $t['completed']): ?>
                                                        <a href="<?= base_url('task/uncomplete/' . $t['task_id']) ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Tandai tugas sebagai pending?')"><i class="bi bi-clock"></i> Pending</a>
                                                    <?php else: ?>
                                                        <a href="<?= base_url('task/complete/' . $t['task_id']) ?>" class="btn btn-sm btn-success" onclick="return confirm('Tandai tugas sebagai selesai?')"><i class="bi bi-check"></i> Selesai</a>
                                                    <?php endif; ?>
                                                    <a href="<?= base_url('task/delete/' . $t['task_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus tugas ini?')"><i class="bi bi-trash"></i> Hapus</a>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">ID tidak valid</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.task-card {
    background: #fff;
    transition: transform 0.2s;
}
.task-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.task-title {
    color: #333;
    font-size: 1.1rem;
}
.task-meta {
    font-size: 0.9rem;
    line-height: 1.4;
}
.task-status {
    font-size: 0.85rem;
}
.task-actions {
    border-top: 1px solid #eee;
    padding-top: 10px;
}
</style>

<script>
$(document).ready(function() {
    <?php if (!session('user_id')): ?>
    $('.btn-guest-login').click(function(e) {
        e.preventDefault();
        window.location.href = '/auth/login';
    });
    <?php endif; ?>
});
</script>

<?= view('Backend/Template/footer') ?> 
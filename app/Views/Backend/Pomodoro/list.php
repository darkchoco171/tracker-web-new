<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-alarm"></i> Daftar Sesi Pomodoro</h2>
                        <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/create') : base_url('pomodoro/create') ?>" class="btn btn-primary mb-3<?php if (!isset($is_guest) || !$is_guest) { if (!session('user_id')) echo ' btn-guest-login'; } ?>">
                            <i class="bi bi-plus-circle"></i> Tambah Sesi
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
                            <?php if (empty($pomodoros)): ?>
                                <div class="col-12 text-center text-muted py-5">
                                    <i class="bi bi-alarm" style="font-size: 3rem;"></i>
                                    <br><br>
                                    Belum ada sesi Pomodoro.
                                    <?php if (!session('user_id')): ?>
                                        <br><small>Silakan login untuk membuat sesi Pomodoro.</small>
                                    <?php endif; ?>
                                </div>
                            <?php else: foreach ($pomodoros as $p): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="pomodoro-card mb-3 p-3 border rounded">
                                        <div class="pomodoro-title mb-2">
                                            <strong><?= esc($p['title'] ?? '-') ?></strong>
                                        </div>
                                        <div class="pomodoro-meta mb-2 text-muted">
                                            <small><i class="bi bi-clock"></i> Durasi Fokus: <?= esc($p['duration'] ?? 0) ?> menit</small><br>
                                            <small><i class="bi bi-cup-hot"></i> Istirahat: <?= esc($p['break_duration'] ?? 0) ?> menit</small><br>
                                            <small><i class="bi bi-calendar"></i> Dibuat: <?= isset($p['created_at']) ? date('d/m/Y H:i', strtotime($p['created_at'])) : '-' ?></small>
                                        </div>
                                        <div class="pomodoro-status mb-2">
                                            <?php
                                            $statusClass = '';
                                            $statusText = '';
                                            switch ($p['status'] ?? '') {
                                                case 'pending':
                                                    $statusClass = 'bg-secondary';
                                                    $statusText = 'Siap';
                                                    break;
                                                case 'in_progress':
                                                    $statusClass = 'bg-success';
                                                    $statusText = 'Berjalan';
                                                    break;
                                                case 'paused':
                                                    $statusClass = 'bg-warning';
                                                    $statusText = 'Jeda';
                                                    break;
                                                case 'completed':
                                                    $statusClass = 'bg-info';
                                                    $statusText = 'Selesai';
                                                    break;
                                                default:
                                                    $statusClass = 'bg-light text-dark';
                                                    $statusText = '-';
                                            }
                                            ?>
                                            <span class="badge <?= $statusClass ?>">Status: <?= $statusText ?></span>
                                        </div>
                                        <?php if ((isset($is_guest) && $is_guest) || session('user_id')): ?>
                                        <div class="pomodoro-actions mt-3">
                                            <div class="btn-group" role="group">
                                                <?php if (($p['status'] ?? '') === 'pending'): ?>
                                                    <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/start/' . ($p['pomodoro_id'] ?? '')) : base_url('pomodoro/start/' . ($p['pomodoro_id'] ?? '')) ?>" class="btn btn-sm btn-success"><i class="bi bi-play-circle"></i> Mulai</a>
                                                <?php elseif (($p['status'] ?? '') === 'in_progress'): ?>
                                                    <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/timer/' . ($p['pomodoro_id'] ?? '')) : base_url('pomodoro/timer/' . ($p['pomodoro_id'] ?? '')) ?>" class="btn btn-sm btn-info"><i class="bi bi-clock"></i> Timer</a>
                                                    <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/pause/' . ($p['pomodoro_id'] ?? '')) : base_url('pomodoro/pause/' . ($p['pomodoro_id'] ?? '')) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pause-circle"></i> Jeda</a>
                                                <?php elseif (($p['status'] ?? '') === 'paused'): ?>
                                                    <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/timer/' . ($p['pomodoro_id'] ?? '')) : base_url('pomodoro/timer/' . ($p['pomodoro_id'] ?? '')) ?>" class="btn btn-sm btn-info"><i class="bi bi-clock"></i> Timer</a>
                                                    <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/resume/' . ($p['pomodoro_id'] ?? '')) : base_url('pomodoro/resume/' . ($p['pomodoro_id'] ?? '')) ?>" class="btn btn-sm btn-success"><i class="bi bi-play-circle"></i> Lanjutkan</a>
                                                <?php endif; ?>
                                                <?php if (($p['status'] ?? '') !== 'completed'): ?>
                                                    <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/complete/' . ($p['pomodoro_id'] ?? '')) : base_url('pomodoro/complete/' . ($p['pomodoro_id'] ?? '')) ?>" class="btn btn-sm btn-primary" onclick="return confirm('Tandai Pomodoro sebagai selesai?')"><i class="bi bi-check-circle"></i> Selesai</a>
                                                <?php endif; ?>
                                                <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/edit/' . ($p['pomodoro_id'] ?? '')) : base_url('pomodoro/edit/' . ($p['pomodoro_id'] ?? '')) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                                                <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/delete/' . ($p['pomodoro_id'] ?? '')) : base_url('pomodoro/delete/' . ($p['pomodoro_id'] ?? '')) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus Pomodoro ini?')"><i class="bi bi-trash"></i> Hapus</a>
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
.pomodoro-card {
    background: #fff;
    transition: transform 0.2s;
}
.pomodoro-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.pomodoro-title {
    color: #333;
    font-size: 1.1rem;
}
.pomodoro-meta {
    font-size: 0.9rem;
    line-height: 1.4;
}
.pomodoro-status {
    font-size: 0.85rem;
}
.pomodoro-actions {
    border-top: 1px solid #eee;
    padding-top: 10px;
}
</style>

<script>
$(document).ready(function() {
    <?php if ((!isset($is_guest) || !$is_guest) && !session('user_id')): ?>
    $('.btn-guest-login').click(function(e) {
        e.preventDefault();
        window.location.href = '/auth/login';
    });
    <?php endif; ?>
});
</script>

<?= view('Backend/Template/footer') ?> 
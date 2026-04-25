<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Sesi Pomodoro</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><i class="bi bi-alarm"></i> Sesi Pomodoro</h1>
            <a href="<?= base_url('pomodoro/create') ?>" class="btn btn-primary mb-4" style="margin-bottom: 20px;">
                <i class="bi bi-plus"></i> Tambah Sesi
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="row">
        <?php if (empty($pomodoros)): ?>
            <div class="col-md-12 text-center" style="margin-top: 50px;">
                <div class="empty-state">
                    <img src="<?= base_url('Assets/img/timers.png') ?>" alt="No Data" style="width: 100px; opacity: 0.5; margin-bottom: 20px;">
                    <h2 style="color: #94a3b8; font-weight: 400;">Belum ada sesi pomodoro untuk hari ini.</h2>
                    <p style="color: #94a3b8; font-size: 1.8rem;">Mulai fokus dengan membuat sesi baru!</p>
                </div>
            </div>
            
        <?php else: foreach ($pomodoros as $p): ?>
            <div class="col-md-4">
                <div class="panel panel-default shadow-sm" style="border-radius: 15px; border-left: 5px solid #007bff;">
                    <div class="panel-body">
                        <div class="pull-right">
                            <span class="badge <?= $p['status'] === 'completed' ? 'bg-success' : 'bg-warning' ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </div>
                        <h4 style="margin-top: 0;"><?= esc($p['title']) ?></h4>
                        <p class="text-muted small">
                            <i class="bi bi-clock"></i> Fokus: <?= $p['duration'] ?>m | 
                            <i class="bi bi-cup-hot"></i> Break: <?= $p['break_duration'] ?>m
                        </p>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <?php if ($p['status'] !== 'completed'): ?>
                                <a href="<?= base_url('pomodoro/timer/'.$p['pomodoro_id']) ?>" class="btn btn-sm btn-success">
                                    <i class="bi bi-play-fill"></i> Mulai
                                </a>
                                <a href="<?= base_url('pomodoro/edit/'.$p['pomodoro_id']) ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            <?php endif; ?>
                            
                            <a href="<?= base_url('pomodoro/delete/'.$p['pomodoro_id']) ?>" class="btn btn-sm btn-link text-danger" onclick="return confirm('Hapus sesi ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<style>
/* Tambahan style agar teks empty state persis seperti screenshot */
.empty-state h2 {
    font-size: 2.2rem;
    margin-bottom: 10px;
}
.empty-state p {
    font-size: 1.6rem;
}
</style>

<?= view('Backend/Template/footer') ?>
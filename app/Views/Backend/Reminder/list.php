<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Reminder</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><i class="bi bi-bell"></i> Pengingat Tugas</h1>
            <a href="<?= base_url('reminder/create') ?>" class="btn btn-primary mb-4" style="margin-bottom: 20px;">
                <i class="bi bi-plus"></i> Tambah Pengingat
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="row">
        <?php if (empty($reminders)): ?>
            <div class="col-md-12 text-center" style="margin-top: 80px; margin-bottom: 50px;">
                <img src="Assets/img/reminder.png" width="100" style="opacity: 0.5; margin-bottom: 20px;">
                <h2 style="color: #94a3b8; font-weight: 500; font-size: 2.4rem;">Belum ada pengingat.</h2>
                <p style="color: #cbd5e1; font-size: 1.8rem;">Jangan biarkan tugasmu terlewatkan!</p>
            </div>
        <?php else: foreach ($reminders as $r): ?>
            <div class="col-md-4 mb-4">
                <div class="panel panel-default shadow-sm" style="border-radius: 15px; border-left: 5px solid #f39c12; background: #fff;">
                    <div class="panel-body">
                        <div class="pull-right">
                            <span class="badge <?= $r['is_sent'] ? 'bg-success' : 'bg-warning' ?>" style="padding: 5px 10px;">
                                <?= $r['is_sent'] ? 'Terkirim' : 'Menunggu' ?>
                            </span>
                        </div>
                        <h4 class="fw-bold" style="margin-top: 0; color: #333;"><?= esc($r['title']) ?></h4>
                        <p class="text-danger small fw-bold" style="margin-bottom: 5px;">
                            <i class="bi bi-calendar-event"></i> <?= date('d M Y', strtotime($r['reminder_date'])) ?> | 
                            <i class="bi bi-clock"></i> <?= date('H:i', strtotime($r['reminder_time'])) ?>
                        </p>
                        <p class="text-muted small"><?= esc($r['message']) ?></p>
                        <hr style="margin: 10px 0;">
                        <div class="d-flex justify-content-end">
                            <a href="<?= base_url('reminder/delete/'.$r['reminder_id']) ?>" class="btn btn-sm btn-link text-danger" onclick="return confirm('Hapus pengingat ini?')" style="text-decoration: none;">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<?= view('Backend/Template/footer') ?>
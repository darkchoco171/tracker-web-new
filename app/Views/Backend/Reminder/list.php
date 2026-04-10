<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-bell"></i> Daftar Reminder</h2>
                        <a href="/reminder/create" class="btn btn-primary mb-3<?php if (!session('user_id')) echo ' btn-guest-login'; ?>"><i class="bi bi-plus-circle"></i> Tambah Reminder</a>
                        
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <hr>
                        <div class="row">
                            <?php if (!empty($reminders)): foreach ($reminders as $r): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="reminder-card mb-3 p-3 border rounded">
                                        <div class="reminder-title mb-2">
                                            <strong><?= esc($r['title'] ?? 'Reminder') ?></strong>
                                        </div>
                                        <div class="reminder-message mb-2 text-muted">
                                            <?= esc($r['message'] ?? 'Tidak ada pesan') ?>
                                        </div>
                                        <div class="reminder-meta mb-2">
                                            <small>
                                                <i class="bi bi-calendar"></i> 
                                                <?php
                                                // Handle both old and new date formats
                                                $dateStr = '';
                                                if (!empty($r['reminder_date']) && $r['reminder_date'] != '0000-00-00') {
                                                    $dateStr = date('d/m/Y', strtotime($r['reminder_date']));
                                                } elseif (!empty($r['remind_at']) && $r['remind_at'] != '0000-00-00 00:00:00') {
                                                    $dateStr = date('d/m/Y', strtotime($r['remind_at']));
                                                } else {
                                                    $dateStr = 'Tanggal tidak valid';
                                                }
                                                echo $dateStr;
                                                ?>
                                            </small>
                                            <br>
                                            <small>
                                                <i class="bi bi-clock"></i> 
                                                <?php
                                                // Handle both old and new time formats
                                                $timeStr = '';
                                                if (!empty($r['reminder_time']) && $r['reminder_time'] != '00:00:00') {
                                                    $timeStr = date('H:i', strtotime($r['reminder_time']));
                                                } elseif (!empty($r['remind_at']) && $r['remind_at'] != '0000-00-00 00:00:00') {
                                                    $timeStr = date('H:i', strtotime($r['remind_at']));
                                                } else {
                                                    $timeStr = 'Waktu tidak valid';
                                                }
                                                echo $timeStr;
                                                ?>
                                            </small>
                                        </div>
                                        <div class="reminder-status mb-2">
                                            <?php
                                            $now = new DateTime();
                                            $reminderDateTime = null;
                                            
                                            // Try to create DateTime from available fields
                                            if (!empty($r['reminder_date']) && $r['reminder_date'] != '0000-00-00' && 
                                                !empty($r['reminder_time']) && $r['reminder_time'] != '00:00:00') {
                                                $reminderDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $r['reminder_date'] . ' ' . $r['reminder_time']);
                                            } elseif (!empty($r['remind_at']) && $r['remind_at'] != '0000-00-00 00:00:00') {
                                                $reminderDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $r['remind_at']);
                                            }
                                            
                                            if ($r['is_sent'] ?? false) {
                                                echo '<span class="badge bg-success">Terkirim</span>';
                                            } elseif ($reminderDateTime && $reminderDateTime < $now) {
                                                echo '<span class="badge bg-danger">Terlewat</span>';
                                            } else {
                                                echo '<span class="badge bg-warning">Menunggu</span>';
                                            }
                                            ?>
                                        </div>
                                        <?php if (session('user_id')): ?>
                                        <div class="reminder-actions mt-3">
                                            <?php if (!empty($r['reminder_id'])): ?>
                                                <a href="/reminder/edit/<?= $r['reminder_id'] ?>" class="btn btn-sm btn-warning me-1" title="Edit">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>
                                                <a href="/reminder/delete/<?= $r['reminder_id'] ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Yakin ingin menghapus reminder ini?')" title="Hapus">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">ID tidak valid</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; else: ?>
                                <div class="col-12 text-center text-muted py-5">
                                    <i class="bi bi-bell" style="font-size: 3rem;"></i>
                                    <br><br>
                                    Belum ada reminder yang dibuat.
                                    <?php if (!session('user_id')): ?>
                                        <br><small>Silakan login untuk membuat reminder.</small>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.reminder-card {
    background: #fff;
    transition: transform 0.2s;
}

.reminder-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.reminder-title {
    color: #333;
    font-size: 1.1rem;
}

.reminder-message {
    font-size: 0.9rem;
    line-height: 1.4;
}

.reminder-meta {
    font-size: 0.8rem;
}

.reminder-actions {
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
<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-bell"></i> <?= isset($reminder) ? 'Edit' : 'Tambah' ?> Reminder</h2>
                        
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post" action="<?= isset($reminder) ? base_url('reminder/update/'.$reminder['reminder_id']) : base_url('reminder/store') ?>">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Reminder *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?= isset($reminder) ? esc($reminder['title']) : '' ?>" 
                                       placeholder="Contoh: Deadline Tugas Matematika" required>
                                <div class="form-text">Berikan judul yang jelas untuk reminder ini</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan *</label>
                                <textarea class="form-control" id="message" name="message" rows="3" 
                                          placeholder="Tulis pesan reminder yang detail..." required><?= isset($reminder) ? esc($reminder['message'] ?? '') : '' ?></textarea>
                                <div class="form-text">Tulis pesan yang akan diingatkan</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="reminder_date" class="form-label">Tanggal Reminder *</label>
                                        <input type="date" class="form-control" id="reminder_date" name="reminder_date" 
                                               value="<?= isset($reminder) ? $reminder['reminder_date'] : date('Y-m-d') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="reminder_time" class="form-label">Waktu Reminder *</label>
                                        <input type="time" class="form-control" id="reminder_time" name="reminder_time" 
                                               value="<?= isset($reminder) ? $reminder['reminder_time'] : '09:00' ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> <?= isset($reminder) ? 'Update' : 'Simpan' ?>
                                </button>
                                <a href="<?= base_url('reminder') ?>" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Set minimum date to today
document.getElementById('reminder_date').min = new Date().toISOString().split('T')[0];

// Auto-set time to current time + 1 hour if creating new reminder
<?php if (!isset($reminder)): ?>
document.getElementById('reminder_time').value = new Date(Date.now() + 60*60*1000).toTimeString().slice(0,5);
<?php endif; ?>
</script>

<?= view('Backend/Template/footer') ?> 
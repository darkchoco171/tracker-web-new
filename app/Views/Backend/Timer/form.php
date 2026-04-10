<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-stopwatch"></i> <?= isset($timer) ? 'Edit' : 'Tambah' ?> Timer</h2>
                        <form method="post" action="<?= isset($timer) ? base_url('timer/update/'.$timer['timer_id']) : base_url('timer/store') ?>">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Timer *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?= isset($timer) ? esc($timer['title']) : '' ?>" 
                                       placeholder="Contoh: Timer Belajar Pagi" required>
                                <div class="form-text">Berikan judul yang jelas untuk timer ini</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="task_id" class="form-label">Tugas Terkait <span class="text-muted">(Opsional)</span></label>
                                <select class="form-select" id="task_id" name="task_id">
                                    <option value="">Pilih Tugas (Opsional)</option>
                                    <?php foreach ($tasks as $task): ?>
                                        <option value="<?= $task['task_id'] ?>" 
                                                <?= (isset($timer) && $timer['task_id'] == $task['task_id']) || (isset($task_id) && $task_id == $task['task_id']) ? 'selected' : '' ?>>
                                            <?= esc($task['title']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Pilih tugas jika timer ini terkait dengan tugas tertentu</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="start_time" class="form-label">Waktu Mulai *</label>
                                        <input type="datetime-local" class="form-control" id="start_time" name="start_time" 
                                               value="<?= isset($timer) ? date('Y-m-d\TH:i', strtotime($timer['start_time'])) : '' ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="end_time" class="form-label">Waktu Selesai <span class="text-muted">(Opsional)</span></label>
                                        <input type="datetime-local" class="form-control" id="end_time" name="end_time" 
                                               value="<?= isset($timer) ? date('Y-m-d\TH:i', strtotime($timer['end_time'])) : '' ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="duration" class="form-label">Durasi (menit) *</label>
                                        <input type="number" class="form-control" id="duration" name="duration" 
                                               value="<?= isset($timer) ? esc($timer['duration']) : '' ?>" 
                                               min="1" max="1440" placeholder="60" required>
                                        <div class="form-text">Durasi timer dalam menit (1-1440 menit)</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="method" class="form-label">Metode Timer *</label>
                                        <select class="form-select" id="method" name="method" required>
                                            <option value="manual" <?= (isset($timer) && $timer['method'] == 'manual') ? 'selected' : '' ?>>Manual</option>
                                            <option value="auto" <?= (isset($timer) && $timer['method'] == 'auto') ? 'selected' : '' ?>>Auto</option>
                                            <option value="pomodoro" <?= (isset($timer) && $timer['method'] == 'pomodoro') ? 'selected' : '' ?>>Pomodoro</option>
                                        </select>
                                        <div class="form-text">Pilih metode timer yang sesuai</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> <?= isset($timer) ? 'Update' : 'Simpan' ?>
                                </button>
                                <a href="<?= base_url('timer') ?>" class="btn btn-secondary">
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
// Auto-calculate duration when start and end time are set
document.getElementById('start_time').addEventListener('change', calculateDuration);
document.getElementById('end_time').addEventListener('change', calculateDuration);

function calculateDuration() {
    const startTime = document.getElementById('start_time').value;
    const endTime = document.getElementById('end_time').value;
    const durationField = document.getElementById('duration');
    
    if (startTime && endTime) {
        const start = new Date(startTime);
        const end = new Date(endTime);
        const diffMs = end - start;
        const diffMins = Math.round(diffMs / (1000 * 60));
        
        if (diffMins > 0) {
            durationField.value = diffMins;
        }
    }
}
</script>

<?= view('Backend/Template/footer') ?> 
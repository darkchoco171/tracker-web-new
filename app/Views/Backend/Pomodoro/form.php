<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4">
                            <i class="bi bi-alarm"></i> <?= isset($pomodoro) ? 'Edit' : 'Tambah' ?> Sesi Pomodoro
                        </h2>
                        <form method="post" action="<?= (isset(
                            $is_guest) && $is_guest) ? base_url('pomodoro-guest/store') : (isset($pomodoro) ? base_url('pomodoro/update/'.$pomodoro['pomodoro_id']) : base_url('pomodoro/store')) ?>">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Sesi *</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    value="<?= isset($pomodoro) ? esc($pomodoro['title']) : '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="duration" class="form-label">Durasi Fokus (menit) *</label>
                                <input type="number" class="form-control" id="duration" name="duration"
                                    value="<?= isset($pomodoro) ? esc($pomodoro['duration']) : 25 ?>" min="1" max="180" required>
                            </div>
                            <div class="mb-3">
                                <label for="break_duration" class="form-label">Durasi Istirahat (menit) *</label>
                                <input type="number" class="form-control" id="break_duration" name="break_duration"
                                    value="<?= isset($pomodoro) ? esc($pomodoro['break_duration']) : 5 ?>" min="1" max="60" required>
                            </div>
                            <?php if (isset($pendingTasks) && is_array($pendingTasks) && count($pendingTasks) > 0): ?>
                            <div class="mb-3">
                                <label for="task_id" class="form-label">Tugas Terkait (opsional)</label>
                                <select class="form-select" id="task_id" name="task_id">
                                    <option value="">Pilih Tugas</option>
                                    <?php foreach ($pendingTasks as $task): ?>
                                        <option value="<?= $task['task_id'] ?>"
                                            <?= (isset($pomodoro) && $pomodoro['task_id'] == $task['task_id']) ? 'selected' : '' ?>>
                                            <?= esc($task['title']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> Simpan
                                </button>
                                <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest') : base_url('pomodoro') ?>" class="btn btn-secondary">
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

<?= view('Backend/Template/footer') ?>
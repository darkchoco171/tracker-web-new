<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Tambah Pomodoro</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><i class="bi bi-plus-circle"></i> Tambah Sesi Pomodoro</h1>
        </div>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <form method="post" action="<?= isset($pomodoro) ? base_url('pomodoro/update/'.$pomodoro['pomodoro_id']) : base_url('pomodoro/store') ?>">
                <div class="form-group">
                    <label>Judul Sesi *</label>
                    <input type="text" name="title" class="form-control" value="<?= isset($pomodoro) ? esc($pomodoro['title']) : '' ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Durasi Fokus (Menit) *</label>
                            <input type="number" name="duration" class="form-control" value="<?= isset($pomodoro) ? $pomodoro['duration'] : '25' ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Istirahat (Menit) *</label>
                            <input type="number" name="break_duration" class="form-control" value="<?= isset($pomodoro) ? $pomodoro['break_duration'] : '5' ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Tugas Terkait (Opsional)</label>
                    <select name="task_id" class="form-control">
                        <option value="">-- Tidak terhubung ke tugas --</option>
                        <?php foreach ($pendingTasks as $task): ?>
                            <option value="<?= $task['task_id'] ?>" <?= (isset($pomodoro) && $pomodoro['task_id'] == $task['task_id']) ? 'selected' : '' ?>>
                                <?= esc($task['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= view('Backend/Template/footer') ?>
<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-list-task"></i> <?= isset($task) ? 'Edit' : 'Tambah' ?> Tugas</h2>
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        <form method="post" action="<?= isset($task) ? base_url('task/update/'.$task['task_id']) : base_url('task/store') ?>">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Tugas *</label>
                                <input type="text" class="form-control" id="title" name="title" value="<?= isset($task) ? esc($task['title']) : '' ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="category" class="form-label">Kategori</label>
                                <input type="text" class="form-control" id="category" name="category" value="<?= isset($task) ? esc($task['category']) : '' ?>">
                            </div>
                            <div class="mb-3">
                                <label for="priority" class="form-label">Prioritas *</label>
                                <select class="form-select" id="priority" name="priority" required>
                                    <option value="low" <?= (isset($task) && $task['priority'] == 'low') ? 'selected' : '' ?>>Low</option>
                                    <option value="medium" <?= (!isset($task) || $task['priority'] == 'medium') ? 'selected' : '' ?>>Medium</option>
                                    <option value="high" <?= (isset($task) && $task['priority'] == 'high') ? 'selected' : '' ?>>High</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="deadline" class="form-label">Deadline *</label>
                                <input type="datetime-local" class="form-control" id="deadline" name="deadline" value="<?= isset($task) && $task['deadline'] ? date('Y-m-d\TH:i', strtotime($task['deadline'])) : '' ?>" required>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('task') ?>" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('Backend/Template/footer') ?> 
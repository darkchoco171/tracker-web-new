<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Daftar Tugas</li>
        </ol>
    </div>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="m-0 fw-bold"><i class="bi bi-list-task text-primary"></i> Daftar Tugas</h2>
                            <a href="<?= base_url('task/create') ?>" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-plus-lg"></i> Tambah Tugas
                            </a>
                        </div>

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success border-0 shadow-sm mb-4"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>

                        <hr class="my-4" style="opacity: 0.1;">

                        <div class="row g-4">
                            <?php if (empty($tasks)): ?>
                                <div class="col-12 text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" style="opacity: 0.5;">
                                    <h4 class="text-muted mt-3">Belum ada tugas untuk hari ini.</h4>
                                    <p class="text-secondary">Mulai fokus dengan menambah tugas baru!</p>
                                </div>
                            <?php else: foreach ($tasks as $t): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="task-card h-100 p-4 border rounded-4 shadow-sm position-relative <?= $t['completed'] ? 'task-done' : '' ?>">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="badge rounded-pill bg-<?= ($t['priority'] === 'High') ? 'danger' : (($t['priority'] === 'Medium') ? 'warning' : 'info') ?>">
                                                <?= $t['priority'] ?>
                                            </span>
                                            <span class="text-muted small">#<?= $t['task_id'] ?></span>
                                        </div>

                                        <h4 class="fw-bold mb-2 text-dark"><?= esc($t['title']) ?></h4>
                                        <p class="text-secondary small mb-3"><?= esc($t['description']) ?: 'Tidak ada deskripsi.' ?></p>

                                        <div class="task-info mb-4">
                                            <div class="mb-1 text-muted small"><i class="bi bi-tag-fill me-2"></i> <?= esc($t['category']) ?></div>
                                            <div class="text-muted small"><i class="bi bi-calendar-event-fill me-2"></i> Deadline: <?= $t['deadline'] ? date('d M Y', strtotime($t['deadline'])) : '-' ?></div>
                                        </div>

                                        <div class="d-flex gap-2 pt-3 border-top">
                                            <a href="<?= base_url('task/toggle/' . $t['task_id']) ?>" 
                                               class="btn btn-sm <?= $t['completed'] ? 'btn-success' : 'btn-outline-secondary' ?> flex-grow-1 rounded-pill">
                                                <i class="bi <?= $t['completed'] ? 'bi-check-circle-fill' : 'bi-circle' ?> me-1"></i>
                                                <?= $t['completed'] ? 'Selesai' : 'Tandai Selesai' ?>
                                            </a>
                                            <a href="<?= base_url('task/edit/' . $t['task_id']) ?>" class="btn btn-sm btn-light rounded-circle shadow-sm">
                                                <i class="bi bi-pencil text-warning"></i>
                                            </a>
                                            <a href="<?= base_url('task/delete/' . $t['task_id']) ?>" 
                                               class="btn btn-sm btn-light rounded-circle shadow-sm" 
                                               onclick="return confirm('Hapus tugas ini?')">
                                                <i class="bi bi-trash text-danger"></i>
                                            </a>
                                        </div>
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
        background: #ffffff;
        transition: all 0.3s cubic-bezier(.25,.8,.25,1);
        border: 1px solid #f0f0f0 !important;
    }
    .task-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        border-color: #0d6efd !important;
    }
    .task-done {
        background-color: #f8fff9 !important;
        border-color: #d1e7dd !important;
        opacity: 0.8;
    }
    .task-done h4 {
        text-decoration: line-through;
        color: #6c757d !important;
    }
    .rounded-4 { border-radius: 1.25rem !important; }
</style>

<?= view('Backend/Template/footer') ?>
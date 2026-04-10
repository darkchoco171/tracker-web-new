<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title mb-4"><i class="bi bi-stopwatch"></i> Daftar Timer</h2>
                        <a href="/timer/create<?= isset($task_id) && $task_id ? '?task_id='.$task_id : '' ?>" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah Timer</a>
                        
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
                        
                        <div class="table-responsive">
                            <table id="timerTable" class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Timer</th>
                                        <th>Tugas Terkait</th>
                                        <th>Mulai</th>
                                        <th>Selesai</th>
                                        <th>Durasi (menit)</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (!empty($timers)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($timers as $timer): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <strong><?= esc($timer['title'] ?? 'Timer ' . $timer['timer_id']) ?></strong>
                                                <br><small class="text-muted"><?= esc($timer['timer_id']) ?></small>
                                            </td>
                                            <td>
                                                <?php if ($timer['task_id']): ?>
                                                    <span class="badge bg-info"><?= esc($timer['task_id']) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $timer['start_time'] ? date('H:i:s', strtotime($timer['start_time'])) : '-' ?></td>
                                            <td><?= $timer['end_time'] ? date('H:i:s', strtotime($timer['end_time'])) : '-' ?></td>
                                            <td>
                                                <span class="badge bg-primary"><?= esc($timer['duration']) ?> menit</span>
                                            </td>
                                            <td><?= esc($timer['method'] ?? '-') ?></td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                $statusText = '';
                                                switch ($timer['status'] ?? 'pending') {
                                                    case 'pending':
                                                        $statusClass = 'bg-secondary';
                                                        $statusText = 'Siap';
                                                        break;
                                                    case 'running':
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
                                                    case 'stopped':
                                                        $statusClass = 'bg-danger';
                                                        $statusText = 'Berhenti';
                                                        break;
                                                    default:
                                                        $statusClass = 'bg-secondary';
                                                        $statusText = 'Siap';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($timer['created_at'])) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <?php if ($timer['method'] === 'manual'): ?>
                                                        <a href="/timer/run/<?= $timer['timer_id'] ?>" class="btn btn-sm btn-success me-1" title="Jalankan">
                                                            <i class="bi bi-play"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <a href="/timer/edit/<?= $timer['timer_id'] ?>" class="btn btn-sm btn-warning me-1" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="/timer/delete/<?= $timer['timer_id'] ?>" class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Yakin ingin menghapus timer ini?')" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">
                                            <i class="bi bi-stopwatch" style="font-size: 2rem;"></i>
                                            <br>Belum ada timer yang dibuat.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('#timerTable').DataTable({
        "order": [[8, "desc"]], // Sort by created_at descending
        "pageLength": 10,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>
<?= view('Backend/Template/footer') ?> 
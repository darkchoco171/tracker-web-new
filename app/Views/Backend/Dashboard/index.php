<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px; background-color: #d1e7dd; color: #0f5132; padding: 15px; position: relative;">
                <i class="bi bi-check-circle-fill me-2"></i> 
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="position: absolute; right: 10px; top: 10px;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px; background-color: #f8d7da; color: #842029; padding: 15px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> 
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>    
        <div class="dashboard-header mb-4" style="background:none;box-shadow:none;border:none;padding:10px;margin-bottom:0;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center" style="background:none;box-shadow:none;border:none;padding:0;">
                <div style="color:#6c757d;font-size:1rem;font-weight:500;text-align:right;margin-bottom:0.5rem;background:none;border:none;box-shadow:none;"><?= strftime('%a, %d %b %Y', strtotime(date('Y-m-d'))) ?></div>
            </div>
        </div>
        <div class="welcome-banner mb-4 text-center">
            <span class="welcome-title">Halo, <span><?= session('fullname') ?: (session('user_id') ? 'User' : 'User') ?></span>! Selamat Datang di Aplikasi Fokusin <span class="welcome-icon">🎉</span></span>
            <div class="welcome-subtitle mt-2">Kelola tugas, pomodoro, reminder, dan report Anda di sini</div>
        </div>
        <?php if (!session('user_id')): ?>
            <?php endif; ?>

        <?php if (session('user_id')): ?>
            <?php endif; ?>
        <div class="dashboard-header-custom mb-4">
            <div class="icon"><i class="bi bi-easel"></i></div>
            <div>
                <div class="title">Dashboard saya</div>
            </div>
        </div>
        <?php if (!session('user_id')): ?>
        <div class="alert alert-warning mt-4" role="alert">
            Anda harus <a href="<?= base_url('auth/login') ?>">login</a> atau <a href="<?= base_url('auth/register') ?>">register</a> untuk mengakses fitur tugas dan lainnya.
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card dashboard-card text-bg-primary h-100">
                    <div class="card-body text-center">
                        <div class="mb-2"><i class="bi bi-list-task" style="font-size:2.5em;"></i></div>
                        <h3 class="card-title mb-0"><?= $stat['tasks'] ?></h3>
                        <div class="card-text">Total Tugas</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card text-bg-success h-100">
                    <div class="card-body text-center">
                        <div class="mb-2"><i class="bi bi-alarm" style="font-size:2.5em;"></i></div>
                        <h3 class="card-title mb-0"><?= $stat['pomodoros'] ?></h3>
                        <div class="card-text">Sesi Pomodoro</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card text-bg-warning h-100">
                    <div class="card-body text-center">
                        <div class="mb-2"><i class="bi bi-bell" style="font-size:2.5em;"></i></div>
                        <h3 class="card-title mb-0"><?= $stat['reminders'] ?></h3>
                        <div class="card-text">Reminder Aktif</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card text-bg-info h-100">
                    <div class="card-body text-center">
                        <div class="mb-2"><i class="bi bi-clipboard-data" style="font-size:2.5em;"></i></div>
                        <h3 class="card-title mb-0"><?= $stat['reports'] ?></h3>
                        <div class="card-text">Total Report</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <a href="<?= session('user_id') ? base_url('task') : 'javascript:void(0);' ?>" class="btn btn-outline-primary w-100 py-3 btn-guest-redirect"><i class="bi bi-list-task me-2"></i>List Tugas</a>
            </div>
            <div class="col-md-3">
                <a href="<?= base_url('pomodoro') ?>" class="btn btn-outline-success w-100 py-3"><i class="bi bi-alarm me-2"></i>Sesi Pomodoro</a>
            </div>
            <div class="col-md-3">
                <a href="<?= session('user_id') ? base_url('reminder') : 'javascript:void(0);' ?>" class="btn btn-outline-warning w-100 py-3 btn-guest-redirect"><i class="bi bi-bell me-2"></i>Daftar Reminder</a>
            </div>
            <div class="col-md-3">
                <a href="<?= session('user_id') ? base_url('report') : 'javascript:void(0);' ?>" class="btn btn-outline-info w-100 py-3 btn-guest-redirect"><i class="bi bi-clipboard-data me-2"></i>Lihat Report</a>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Statistik Cards untuk User Login -->
        <?php if (session('user_id')): ?>
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card dashboard-card text-bg-success h-100">
                    <div class="card-body text-center">
                        <div class="mb-2"><i class="bi bi-check-circle" style="font-size:2.5em;"></i></div>
                        <h3 class="card-title mb-0"><?= $taskStats['completed'] ?? 0 ?></h3>
                        <div class="card-text">Tugas Selesai</div>
                        <small class="text-light">dari <?= $taskStats['total'] ?? 0 ?> total</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card text-bg-warning h-100">
                    <div class="card-body text-center">
                        <div class="mb-2"><i class="bi bi-clock" style="font-size:2.5em;"></i></div>
                        <h3 class="card-title mb-0"><?= $taskStats['pending'] ?? 0 ?></h3>
                        <div class="card-text">Tugas Pending</div>
                        <small class="text-light"><?= $taskStats['completion_rate'] ?? 0 ?>% completion rate</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card text-bg-info h-100">
                    <div class="card-body text-center">
                        <div class="mb-2"><i class="bi bi-alarm" style="font-size:2.5em;"></i></div>
                        <h3 class="card-title mb-0"><?= $pomodoroStats['total_hours'] ?? 0 ?>h</h3>
                        <div class="card-text">Total Waktu Fokus</div>
                        <small class="text-light"><?= $pomodoroStats['total_sessions'] ?? 0 ?> sesi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card text-bg-primary h-100">
                    <div class="card-body text-center">
                        <div class="mb-2"><i class="bi bi-bell" style="font-size:2.5em;"></i></div>
                        <h3 class="card-title mb-0"><?= $reminderStats['pending'] ?? 0 ?></h3>
                        <div class="card-text">Reminder Pending</div>
                        <small class="text-light"><?= $reminderStats['sent_rate'] ?? 0 ?>% sent rate</small>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Card Statistik Akumulasi -->
        <div class="dashboard-card-chart mb-4" style="max-width:900px;margin:auto;">
            <h5>Statistik Akumulasi</h5>
            <div class="row">
            <div class="col-md-6">
                <canvas id="line-chart" width="400" height="200"></canvas>
            </div>
            <div class="col-md-6">
                <canvas id="bar-chart" width="400" height="200"></canvas>
            </div>
            </div>
            <div class="row">
            <div class="col-md-6">
                <canvas id="doughnut-chart" width="400" height="200"></canvas>
            </div>
            <div class="col-md-6">
                <canvas id="pie-chart" width="400" height="200"></canvas>
            </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="fw-bold mb-2" style="font-size:1rem;"><i class="bi bi-list-task"></i> Riwayat Tugas Terbaru</div>
                    <?php if (!empty($recentTasks)): foreach (array_slice($recentTasks,0,2) as $task): ?>
                        <div class="mb-2">
                            <span class="fw-semibold"><?= esc($task['title']) ?></span>
                            <span class="badge bg-secondary ms-2"><?= esc($task['category']) ?></span><br>
                            <span class="text-muted" style="font-size:0.95em;">Deadline: <?= isset($task['deadline']) ? date('d-m-Y H:i', strtotime($task['deadline'])) : '-' ?></span><br>
                            <span class="text-muted" style="font-size:0.95em;">Dibuat: <b><?= date('d M Y H:i', strtotime($task['created_at'])) ?></b></span>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="text-muted">Belum ada tugas.</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="fw-bold mb-2" style="font-size:1rem;"><i class="bi bi-bell"></i> Riwayat Reminder Terbaru</div>
                    <?php if (!empty($recentReminders)): foreach (array_slice($recentReminders,0,2) as $reminder): ?>
                        <div class="mb-2">
                            <span class="fw-semibold">Pesan: <?= esc($reminder['message'] ?? '-') ?></span><br>
                            <span class="text-muted" style="font-size:0.95em;">Waktu: <b><?= isset($reminder['remind_at']) ? date('d M Y H:i', strtotime($reminder['remind_at'])) : '-' ?></b></span><br>
                            <span class="text-muted" style="font-size:0.95em;">Status: <span class="badge bg-<?= isset($reminder['is_sent']) && $reminder['is_sent'] ? 'success' : 'warning' ?> text-capitalize"><?= isset($reminder['is_sent']) && $reminder['is_sent'] ? 'Terkirim' : 'Belum' ?></span></span>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="text-muted">Belum ada reminder.</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="fw-bold mb-2" style="font-size:1rem;"><i class="bi bi-clipboard-data"></i> Riwayat Report Terbaru</div>
                    <?php if (!empty($recentReports)): foreach (array_slice($recentReports,0,2) as $report): ?>
                        <div class="mb-2">
                            <span class="fw-semibold">Periode: <?= esc($report['period'] ?? '-') ?></span><br>
                            <span class="text-muted" style="font-size:0.95em;">Dibuat: <b><?= isset($report['generated_at']) ? date('d M Y H:i', strtotime($report['generated_at'])) : '-' ?></b></span><br>
                            <span class="text-muted" style="font-size:0.95em;">File: <b><?= esc($report['file_name'] ?? '-') ?></b></span>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="text-muted">Belum ada report.</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="fw-bold mb-2" style="font-size:1rem;"><i class="bi bi-alarm"></i> Total Sesi Pomodoro</div>
                    <div class="mb-2">
                        <span class="fw-semibold">Total Sesi: </span>
                        <span class="badge bg-success ms-2"><?= !empty($recentPomodoros) ? count($recentPomodoros) : 0 ?></span>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <!-- </hr> -->
        
        <?php if (!session('user_id')): ?>
        <script>
        document.querySelectorAll('.btn-guest-redirect').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                window.location.href = '<?= base_url('auth/login') ?>';
            });
        });
        </script>
        <?php endif; ?>
        <hr>
        
        <script>
        // Data real dari controller
        var isLogin = <?= session('user_id') ? 'true' : 'false' ?>;
        var taskStats = <?= json_encode($taskStats ?? []) ?>;
        var pomodoroStats = <?= json_encode($pomodoroStats ?? []) ?>;
        var reminderStats = <?= json_encode($reminderStats ?? []) ?>;

        // Chart objects untuk update real-time
        var pieChart, donutChart, barChart, lineChart;

        // Function untuk update chart data
        function updateChartData() {
            if (!isLogin) return;
            
            fetch('/dashboard/chart-data')
                .then(response => response.json())
                .then(data => {
                    console.log('Chart data updated:', data);
                    
                    // Update pie chart
                    if (pieChart && data.pieChart) {
                        pieChart.data = data.pieChart.data;
                        pieChart.update();
                    }
                    
                    // Update donut chart
                    if (donutChart && data.donutChart) {
                        donutChart.data = data.donutChart.data;
                        donutChart.update();
                    }
                    
                    // Update bar chart
                    if (barChart && data.barChart) {
                        barChart.data.datasets[0].data = data.barChart.data;
                        barChart.update();
                    }
                    
                    // Update line chart
                    if (lineChart && data.lineChart) {
                        lineChart.data.datasets[0].data = data.lineChart.data;
                        lineChart.update();
                    }
                    
                    // Update statistik cards
                    updateStatsCards();
                })
                .catch(error => {
                    console.error('Error updating chart data:', error);
                });
        }

        // Function untuk update statistik cards
        function updateStatsCards() {
            fetch('/dashboard/stats')
                .then(response => response.json())
                .then(data => {
                    // Update task stats cards
                    const taskCards = document.querySelectorAll('.card-title');
                    if (taskCards[0]) {
                        taskCards[0].textContent = data.taskStats.completed || 0;
                    }
                    if (taskCards[1]) {
                        taskCards[1].textContent = data.taskStats.pending || 0;
                    }
                    
                    // Update completion rate
                    const completionRateElement = document.querySelector('.card-text');
                    if (completionRateElement && completionRateElement.textContent.includes('completion rate')) {
                        completionRateElement.textContent = `${data.taskStats.completion_rate || 0}% completion rate`;
                    }
                    
                    // Update pomodoro stats
                    if (taskCards[2]) {
                        taskCards[2].textContent = `${data.pomodoroStats.total_hours || 0}h`;
                    }
                    
                    // Update reminder stats
                    if (taskCards[3]) {
                        taskCards[3].textContent = data.reminderStats.pending || 0;
                    }
                })
                .catch(error => {
                    console.error('Error updating stats cards:', error);
                });
        }

        // Chart 1: Task Progress (Pie Chart)
        var ctx1 = document.getElementById('pie-chart').getContext('2d');
        var data1 = [
            {value: taskStats.completed || 0, color: '#28a745', highlight: '#34ce57', label: 'Tugas Selesai'},
            {value: taskStats.pending || 0, color: '#ffc107', highlight: '#ffdb4d', label: 'Tugas Pending'}
        ];
        window.pieChart = new Chart(ctx1).Pie(data1, {responsive:true});

        // Chart 2: Activity Overview (Bar Chart)
        var ctx2 = document.getElementById('bar-chart').getContext('2d');
        var data2 = {
            labels: ['Total Tugas', 'Sesi Pomodoro', 'Reminder Aktif'],
            datasets: [{
                label: 'Jumlah',
                fillColor: '#007bff',
                strokeColor: '#007bff',
                highlightFill: '#0056b3',
                highlightStroke: '#007bff',
                data: [taskStats.total || 0, pomodoroStats.total_sessions || 0, reminderStats.total || 0]
            }]
        };
        window.barChart = new Chart(ctx2).Bar(data2, {responsive:true, scaleBeginAtZero:true});

        // Chart 3: Task Status (Doughnut Chart)
        var ctx3 = document.getElementById('doughnut-chart').getContext('2d');
        var data3 = [
            {value: taskStats.completed || 0, color: '#28a745', highlight: '#34ce57', label: 'Tugas Selesai'},
            {value: taskStats.pending || 0, color: '#ffc107', highlight: '#ffdb4d', label: 'Tugas Pending'}
        ];
        window.donutChart = new Chart(ctx3).Doughnut(data3, {responsive:true});

        // Chart 4: Reminder Status (Line Chart)
        var ctx4 = document.getElementById('line-chart').getContext('2d');
        var data4 = {
            labels: ['Reminder Terkirim', 'Reminder Pending'],
            datasets: [{
                label: 'Status Reminder',
                fillColor: 'rgba(220, 53, 69, 0.2)',
                strokeColor: '#dc3545',
                pointColor: '#dc3545',
                pointStrokeColor: '#fff',
                pointHighlightFill: '#fff',
                pointHighlightStroke: '#dc3545',
                data: [reminderStats.sent || 0, reminderStats.pending || 0]
            }]
        };
        window.lineChart = new Chart(ctx4).Line(data4, {responsive:true, scaleBeginAtZero:true});

        // Auto-refresh setiap 30 detik (tanpa tombol manual)
        if (isLogin) {
            setInterval(updateChartData, 30000); // 30 detik
        }
        </script>
    </div>
</div>
<?= view('Backend/Template/footer') ?> 
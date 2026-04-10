<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-clock"></i> Pomodoro Timer - <?= $pomodoro['title'] ?></h3>
                    </div>
                    <div class="card-body text-center">
                        <!-- Tabs Mode -->
                        <ul class="nav nav-tabs justify-content-center mb-4" id="modeTabs">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" onclick="setMode('pomodoro'); return false;">Pomodoro</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" onclick="setMode('short'); return false;">Short Break</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" onclick="setMode('long'); return false;">Long Break</a>
                            </li>
                        </ul>

                        <!-- Timer Display -->
                        <div class="timer-circle mb-4">
                            <div class="timer-text" id="timer-display">
                                <?= sprintf('%02d:%02d', floor($pomodoro['duration'] / 60), $pomodoro['duration'] % 60) ?>
                            </div>
                            <div class="timer-label">Fokus</div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar" id="timer-progress" style="width: 0%"></div>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <span class="badge bg-secondary" id="status-badge">Siap</span>
                        </div>

                        <!-- Controls -->
                        <div class="mb-3">
                            <button class="btn btn-success btn-lg" id="start-btn" onclick="startTimer()">
                                <i class="bi bi-play"></i> Mulai
                            </button>
                            <button class="btn btn-warning btn-lg" id="pause-btn" onclick="pauseTimer()" style="display:none;">
                                <i class="bi bi-pause"></i> Jeda
                            </button>
                            <button class="btn btn-danger btn-lg" id="stop-btn" onclick="stopTimer()" style="display:none;">
                                <i class="bi bi-stop"></i> Stop
                            </button>
                            <a href="<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest') : base_url('pomodoro') ?>" class="btn btn-secondary btn-lg">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>

                        <!-- Info -->
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Durasi:</strong> <?= $pomodoro['duration'] ?> menit</p>
                                <p><strong>Break:</strong> <?= $pomodoro['break_duration'] ?> menit</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Sisa Waktu:</strong> <span id="remaining-time"><?= $pomodoro['duration'] ?> menit</span></p>
                                <p><strong>Status:</strong> <span id="current-status"><?= ucfirst($pomodoro['status']) ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timer-circle {
    width: 300px;
    height: 300px;
    border: 10px solid #007bff;
    border-radius: 50%;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: linear-gradient(45deg, #007bff, #0056b3);
    color: white;
}

.timer-text {
    font-size: 4rem;
    font-weight: bold;
    font-family: monospace;
}

.timer-label {
    font-size: 1.5rem;
    margin-top: 10px;
}
</style>

<script>
let modes = {
    pomodoro: <?= $pomodoro['duration'] * 60 ?>,
    short: <?= ($pomodoro['break_duration'] ?? 5) * 60 ?>,
    long: 15 * 60 // default 15 menit
};
let currentMode = 'pomodoro';
let totalSeconds = modes[currentMode];
let currentSeconds = <?= isset($pomodoro['elapsed_time']) ? (int)$pomodoro['elapsed_time'] : 0 ?>;
let timer;
let isRunning = false;
const pomodoroId = '<?= $pomodoro['pomodoro_id'] ?>';

function setMode(mode) {
    currentMode = mode;
    totalSeconds = modes[mode];
    // Jika mode pomodoro, lanjutkan dari progress terakhir
    currentSeconds = (mode === 'pomodoro') ? <?= isset($pomodoro['elapsed_time']) ? (int)$pomodoro['elapsed_time'] : 0 ?> : 0;
    updateDisplay();
    // Update tab active
    document.querySelectorAll('#modeTabs .nav-link').forEach((el, idx) => {
        el.classList.remove('active');
        if ((mode === 'pomodoro' && idx === 0) ||
            (mode === 'short' && idx === 1) ||
            (mode === 'long' && idx === 2)) {
            el.classList.add('active');
        }
    });
    // Update label
    document.querySelector('.timer-label').textContent =
        mode === 'pomodoro' ? 'Fokus' : (mode === 'short' ? 'Short Break' : 'Long Break');
    stopTimer();
}

function updateDisplay() {
    const remaining = totalSeconds - currentSeconds;
    const minutes = Math.floor(remaining / 60);
    const seconds = remaining % 60;
    document.getElementById('timer-display').textContent = 
        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    const progress = (currentSeconds / totalSeconds) * 100;
    document.getElementById('timer-progress').style.width = progress + '%';
    document.getElementById('remaining-time').textContent = Math.ceil(remaining / 60) + ' menit';
}

function persistTimer(status) {
    // Kirim progress ke backend
    fetch('<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/updateTimer') : base_url('pomodoro/updateTimer') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `pomodoro_id=${encodeURIComponent(pomodoroId)}&elapsed=${currentSeconds}&status=${status}`
    });
}

function startTimer() {
    if (isRunning) return;
    isRunning = true;
    document.getElementById('start-btn').style.display = 'none';
    document.getElementById('pause-btn').style.display = 'inline-block';
    document.getElementById('stop-btn').style.display = 'inline-block';
    document.getElementById('status-badge').textContent = 'Berjalan';
    document.getElementById('status-badge').className = 'badge bg-success';
    document.getElementById('current-status').textContent = 'Berjalan';
    persistTimer('in_progress');
    timer = setInterval(() => {
        currentSeconds++;
        updateDisplay();
        if (currentSeconds % 10 === 0) {
            persistTimer('in_progress');
        }
        if (currentSeconds >= totalSeconds) {
            stopTimer();
            persistTimer('completed');
            // Update status pomodoro & timer ke completed
            fetch('<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest/complete-ajax/' . $pomodoro['pomodoro_id']) : base_url('pomodoro/complete-ajax/' . $pomodoro['pomodoro_id']) ?>', { method: 'POST' })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('Sesi selesai! Status sudah diupdate.');
                        window.location.href = '<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest') : base_url('pomodoro') ?>';
                    } else {
                        alert('Sesi selesai, tapi gagal update status: ' + (data.message || '')); 
                        window.location.href = '<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest') : base_url('pomodoro') ?>';
                    }
                })
                .catch(() => {
                    alert('Sesi selesai, tapi gagal update status.');
                    window.location.href = '<?= (isset($is_guest) && $is_guest) ? base_url('pomodoro-guest') : base_url('pomodoro') ?>';
                });
        }
    }, 1000);
}

function pauseTimer() {
    if (!isRunning) return;
    isRunning = false;
    clearInterval(timer);
    document.getElementById('pause-btn').style.display = 'none';
    document.getElementById('start-btn').style.display = 'inline-block';
    document.getElementById('status-badge').textContent = 'Jeda';
    document.getElementById('status-badge').className = 'badge bg-warning';
    document.getElementById('current-status').textContent = 'Jeda';
    persistTimer('paused');
}

function stopTimer() {
    isRunning = false;
    clearInterval(timer);
    document.getElementById('start-btn').style.display = 'inline-block';
    document.getElementById('pause-btn').style.display = 'none';
    document.getElementById('stop-btn').style.display = 'none';
    document.getElementById('status-badge').textContent = 'Selesai';
    document.getElementById('status-badge').className = 'badge bg-info';
    document.getElementById('current-status').textContent = 'Selesai';
    persistTimer('completed');
}

// Inisialisasi
// Saat reload, lanjutkan dari progress terakhir

document.addEventListener('DOMContentLoaded', function() {
    setMode('pomodoro');
    updateDisplay();
});
</script>

<?= view('Backend/Template/footer') ?> 
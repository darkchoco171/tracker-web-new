<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-clock"></i> Timer Manual - <?= $timer['title'] ?></h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="timer-circle mb-4">
                            <div class="timer-text" id="timer-display">
                                <?= sprintf('%02d:%02d', floor($timer['duration'] / 60), $timer['duration'] % 60) ?>
                            </div>
                            <div class="timer-label">Timer Manual</div>
                        </div>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar" id="timer-progress" style="width: 1%"></div>
                        </div>
                        
                        <div class="mb-3">
                            <span class="badge bg-secondary" id="status-badge">Siap</span>
                        <!-- </div>
                        <div class="mb-3"> -->
                            <button class="btn btn-success btn-lg" id="start-btn" onclick="startTimer()">
                                <i class="bi bi-play"></i> Mulai
                            </button>
                            <button class="btn btn-warning btn-lg" id="pause-btn" onclick="pauseTimer()" style="display:none;">
                                <i class="bi bi-pause"></i> Jeda
                            </button>
                            <button class="btn btn-danger btn-lg" id="stop-btn" onclick="stopTimer()" style="display:none;">
                                <i class="bi bi-stop"></i> Stop
                            </button>
                        </div>
                        <a href="<?= base_url('timer') ?>" class="btn btn-secondary btn-lg">
                                <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Durasi:</strong> <?= $timer['duration'] ?> menit</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> <span id="current-status"><?= ucfirst($timer['status']) ?></span></p>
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
let totalSeconds = <?= $timer['duration'] * 60 ?>;
let currentSeconds = 0;
let timer;
let isRunning = false;
const timerId = '<?= $timer['timer_id'] ?>';
function updateDisplay() {
    const remaining = totalSeconds - currentSeconds;
    const minutes = Math.floor(remaining / 60);
    const seconds = remaining % 60;
    document.getElementById('timer-display').textContent = 
        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    const progress = (currentSeconds / totalSeconds) * 100;
    document.getElementById('timer-progress').style.width = progress + '%';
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
    timer = setInterval(() => {
        currentSeconds++;
        updateDisplay();
        if (currentSeconds >= totalSeconds) {
            stopTimer();
            fetch('/timer/complete/' + timerId, { method: 'POST' })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('Timer selesai! Status sudah diupdate.');
                        window.location.href = '<?= base_url('timer') ?>';
                    } else {
                        alert('Timer selesai, tapi gagal update status: ' + (data.message || ''));
                        window.location.href = '<?= base_url('timer') ?>';
                    }
                })
                .catch(() => {
                    alert('Timer selesai, tapi gagal update status.');
                    window.location.href = '<?= base_url('timer') ?>';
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
}
document.addEventListener('DOMContentLoaded', function() {
    updateDisplay();
});
</script>
<?= view('Backend/Template/footer') ?> 
<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="container-fluid py-4">
        <div class="card">
            <div class="card-header text-center">
                <h3><i class="bi bi-clock"></i> Pomodoro Timer - <?= $pomodoro['title'] ?></h3>
            </div>
            <div class="card-body text-center">
                <ul class="nav nav-tabs justify-content-center mb-4" id="modeTabs">
                    <li class="nav-item"><a class="nav-link active" href="#" onclick="setMode('pomodoro'); return false;">Pomodoro</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="setMode('short'); return false;">Short Break</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="setMode('long'); return false;">Long Break</a></li>
                </ul>

                <div class="timer-circle mb-4">
                    <div class="timer-text" id="timer-display">00:00</div>
                    <div class="timer-label">Fokus</div>
                </div>

                <div class="progress mb-3" style="height: 20px;">
                    <div class="progress-bar progress-bar-striped active" id="timer-progress" style="width: 0%"></div>
                </div>

                <div class="mb-3">
                    <span class="badge" id="status-badge" style="padding: 10px 20px; font-size: 1.2rem;">Siap</span>
                    <button class="btn btn-success btn-lg" id="start-btn" onclick="startTimer()"><i class="bi bi-play"></i> Mulai</button>
                    <button class="btn btn-warning btn-lg" id="pause-btn" onclick="pauseTimer()" style="display:none;"><i class="bi bi-pause"></i> Jeda</button>
                </div>

                <div class="mb-3">
                    <a href="<?= base_url('pomodoro') ?>" class="btn btn-secondary btn-lg"><i class="bi bi-arrow-left"></i> Kembali</a>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<audio id="bell" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3"></audio>

<style>
.timer-circle {
    width: 250px; height: 250px;
    border: 8px solid #007bff; border-radius: 50%;
    margin: 20px auto; display: flex; flex-direction: column;
    justify-content: center; align-items: center;
    background: #f8f9fa; color: #333;
}
.timer-text { font-size: 4.5rem; font-weight: bold; font-family: monospace; }
.timer-label { font-size: 1.2rem; text-transform: uppercase; color: #666; }
</style>

<script>
let modes = {
    pomodoro: <?= $pomodoro['duration'] * 60 ?>,
    short: <?= ($pomodoro['break_duration'] ?? 5) * 60 ?>,
    long: 15 * 60 
};
let currentMode = 'pomodoro';
let totalSeconds = modes[currentMode];
let currentSeconds = <?= (int)($pomodoro['elapsed_time'] ?? 0) ?>;
let timer;
let isRunning = false;
let sessionCount = 0;
const pomodoroId = '<?= $pomodoro['pomodoro_id'] ?>';

function setMode(mode) {
    clearInterval(timer);
    isRunning = false;
    currentMode = mode;
    totalSeconds = modes[mode];
    currentSeconds = 0;
    
    document.querySelectorAll('#modeTabs .nav-link').forEach(el => el.classList.remove('active'));
    event.currentTarget.classList.add('active');
    
    document.querySelector('.timer-label').textContent = mode === 'pomodoro' ? 'Fokus' : 'Istirahat';
    updateControls('ready');
    updateDisplay();
}

function updateDisplay() {
    const remaining = totalSeconds - currentSeconds;
    const minutes = Math.floor(remaining / 60);
    const seconds = remaining % 60;
    document.getElementById('timer-display').textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    const progress = (currentSeconds / totalSeconds) * 100;
    document.getElementById('timer-progress').style.width = progress + '%';
}

function updateControls(state) {
    const startBtn = document.getElementById('start-btn');
    const pauseBtn = document.getElementById('pause-btn');
    const badge = document.getElementById('status-badge');

    if (state === 'running') {
        startBtn.style.display = 'none';
        pauseBtn.style.display = 'inline-block';
        badge.textContent = 'Berjalan';
        badge.className = 'badge bg-success';
    } else {
        startBtn.style.display = 'inline-block';
        pauseBtn.style.display = 'none';
        badge.textContent = state === 'ready' ? 'Siap' : 'Jeda';
        badge.className = state === 'ready' ? 'badge bg-secondary' : 'badge bg-warning';
    }
}

function persistTimer(status) {
    $.post('<?= base_url('pomodoro/updateTimer') ?>', {
        pomodoro_id: pomodoroId,
        elapsed: currentSeconds,
        status: status
    });
}

function startTimer() {
    if (isRunning) return;
    isRunning = true;
    updateControls('running');
    persistTimer('in_progress');

    timer = setInterval(() => {
        currentSeconds++;
        updateDisplay();

        if (currentSeconds % 10 === 0) persistTimer('in_progress');

        if (currentSeconds >= totalSeconds) {
            clearInterval(timer);
            document.getElementById('bell').play();
            isRunning = false;
            
            if (currentMode === 'pomodoro') {
                sessionCount++;
                persistTimer('completed');
                $.post('<?= base_url('pomodoro/completeAjax/' . $pomodoro['pomodoro_id']) ?>', function(res) {
                    alert("Sesi Fokus Selesai! Saatnya istirahat.");
                    if(sessionCount % 4 === 0) setMode('long'); else setMode('short');
                });
            } else {
                alert("Istirahat selesai! Kembali fokus?");
                setMode('pomodoro');
            }
        }
    }, 1000);
}

function pauseTimer() {
    isRunning = false;
    clearInterval(timer);
    updateControls('paused');
    persistTimer('paused');
}

document.addEventListener('DOMContentLoaded', updateDisplay);
</script>

<?= view('Backend/Template/footer') ?>
<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Setel Reminder</li>
        </ol>
    </div>

    <div class="row" style="margin-top: 20px;">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default" style="border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <div class="panel-heading">Setel Pengingat Baru</div>
                <div class="panel-body">
                    <form method="post" action="<?= base_url('reminder/store') ?>">
                        <div class="form-group">
                            <label class="fw-bold">Judul Reminder *</label>
                            <input type="text" name="title" class="form-control" placeholder="Misal: Deadline Tugas Web" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="fw-bold">Tanggal *</label>
                                    <input type="date" name="reminder_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="fw-bold">Waktu *</label>
                                    <input type="time" name="reminder_time" class="form-control" value="09:00" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="fw-bold">Pesan Pengingat *</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Apa yang harus diingat?" required></textarea>
                        </div>

                        <div class="form-group" style="margin-top: 20px;">
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save"></i> Simpan Pengingat</button>
                            <a href="<?= base_url('reminder') ?>" class="btn btn-default">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('Backend/Template/footer') ?>
<script>
// Fungsi untuk cek reminder yang jatuh tempo setiap 1 menit
function checkReminders() {
    <?php if (session()->get('user_id')): ?>
    // Logika: Bandingkan waktu sekarang dengan waktu reminder di halaman (atau via AJAX)
    let now = new Date();
    let currentTime = now.getHours().toString().padStart(2, '0') + ":" + now.getMinutes().toString().padStart(2, '0');
    let currentDate = now.toISOString().split('T')[0];

    // Sederhananya, jika user sedang buka halaman list, kita beri notifikasi visual
    $('.panel-default').each(function() {
        let rDate = $(this).find('.bi-calendar-event').parent().text().trim().split('|')[0].trim();
        // Kamu bisa kembangkan ini untuk memicu modal pop-up SweetAlert!
    });
    <?php endif; ?>
}

setInterval(checkReminders, 60000); // Cek tiap 60 detik
</script>
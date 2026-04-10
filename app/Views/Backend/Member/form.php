<?= view('Backend/Template/header') ?>
<?= view('Backend/Template/sidebar') ?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <h2 class="page-header">Edit Member</h2>
    <form method="post" action="<?= base_url('member/update/'.$member['user_id']) ?>">
        <div class="form-group">
            <label for="fullname">Nama Lengkap</label>
            <input type="text" class="form-control" id="fullname" name="fullname" value="<?= esc($member['fullname']) ?>" required>
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= esc($member['username']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= esc($member['email']) ?>" required>
        </div>
        <div class="form-group">
            <label for="role">Role</label>
            <select class="form-control" id="role" name="role" required>
                <option value="admin" <?= $member['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="member" <?= $member['role'] === 'pengunjung' ? 'selected' : '' ?>>Member</option>
            </select>
        </div>
        <div class="form-group">
            <label for="password">Password Baru (opsional)</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= base_url('member') ?>" class="btn btn-default">Kembali</a>
    </form>
</div>
<?= view('Backend/Template/footer') ?> 
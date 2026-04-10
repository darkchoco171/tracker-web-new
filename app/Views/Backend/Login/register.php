<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fokusin - Manajemen Tugas Berbasis Web</title>

<link href="/Assets/css/bootstrap.min.css" rel="stylesheet">
<link href="/Assets/css/datepicker3.css" rel="stylesheet">
<link href="/Assets/css/bootstrap-table.css" rel="stylesheet">
<link href="/Assets/css/styles.css" rel="stylesheet">
<link href="/Assets/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<link href="/Assets/css/sweetalert2.min.css" rel="stylesheet">
<link href="/Assets/css/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body>
	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#sidebar-collapse">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="#"><title>Fokusin</title></a>
			</div>
		</div><!-- /.container-fluid -->
	</nav>
</body>
</html>
<script>
document.body.classList.add('login-bg');
</script>
<div style="min: height 100px;vh;display:flex;align-items:center;justify-content:center;">
    <div class="login-card">
        <h2 class="login-title text-center mb-4"><i class="bi bi-person-plus"></i> Register</h2>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <form method="post" action="<?= base_url('auth/doRegister') ?>">
            <div class="mb-3">
                <label for="fullname" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required autofocus>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="position-relative">
                    <input type="password" class="form-control pr-5" id="password" name="password" required>
                    <span class="password-toggle" onclick="togglePassword()">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
            </div>
            <br>
            <button type="submit" class="btn btn-primary w-100 login-btn"><i class="bi bi-person-plus"></i> Register</button>
        </form>
        <br>
        <div class="mt-3 text-center">
            <a href="<?= base_url('auth/login') ?>">Sudah punya akun? <b>Login</b></a>
        </div>
    </div>
</div>
<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.querySelector('.password-toggle i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>
<?= view('Backend/Template/footer') ?> 
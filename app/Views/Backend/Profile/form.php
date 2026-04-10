<?php include APPPATH . 'Views/Backend/Template/header.php'; ?>
<?php include APPPATH . 'Views/Backend/Template/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard-index') ?>"><i class="bi bi-house"></i></a></li>
            <li class="active">Profile</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Profile Settings</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="bi bi-person"></i> User Profile
                </div>
                <div class="panel-body">
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('profile/update') ?>">
                        <div class="form-group">
                            <label for="user_id">User ID</label>
                            <input type="text" class="form-control" value="<?= $user['user_id'] ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label for="fullname">Full Name *</label>
                            <input type="text" class="form-control" name="fullname" value="<?= $user['fullname'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" class="form-control" name="email" value="<?= $user['email'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="password">New Password (leave blank if no change)</label>
                            <input type="password" class="form-control" name="password" minlength="6">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Profile
                        </button>
                        <button type="button" class="btn btn-default" onclick="goBack()">
                            <i class="bi bi-arrow-left"></i> Back
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="bi bi-info-circle"></i> Profile Information
                </div>
                <div class="panel-body">
                    <p><strong>User ID:</strong> <?= $user['user_id'] ?></p>
                    <p><strong>Username:</strong> <?= $user['username'] ?></p>
                    <p><strong>Full Name:</strong> <?= $user['fullname'] ?></p>
                    <p><strong>Email:</strong> <?= $user['email'] ?></p>
                    <p><strong>Role:</strong> <?= ucfirst($user['role']) ?></p>
                    <p><strong>Member Since:</strong> <?= date('d M Y', strtotime($user['created_at'])) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function goBack() {
    // Try to go back in browser history first
    if (window.history.length > 1) {
        window.history.back();
    } else {
        // If no history, redirect to dashboard
        window.location.href = '<?= base_url('dashboard-index') ?>';
    }
}

// Add click event for breadcrumb home icon
document.addEventListener('DOMContentLoaded', function() {
    // Make sure back button is clickable
    const backBtn = document.querySelector('button[onclick="goBack()"]');
    if (backBtn) {
        backBtn.style.cursor = 'pointer';
        backBtn.addEventListener('click', function(e) {
            e.preventDefault();
            goBack();
        });
    }
});
</script>

<?php include APPPATH . 'Views/Backend/Template/footer.php'; ?> 
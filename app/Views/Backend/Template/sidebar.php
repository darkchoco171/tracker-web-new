<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
    <ul class="nav menu">
        <li><a href="<?= base_url('dashboard-index');?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        
        <?php if(session()->get('role') === 'admin'): ?>
        <!-- Admin Menu - All Member Data -->
        <li role="presentation" class="divider"></li>
        <li class="parent">
            <a href="#">
                <i class="bi bi-people"></i> Data Member <span data-toggle="collapse" href="#sub-item-1"><i class="bi bi-chevron-down"></i></span>
            </a>
            <ul class="nav collapse" id="sub-item-1">
                <li><a href="<?= base_url('admin/tasks'); ?>"><i class="bi bi-list-task"></i> Semua Tugas</a></li>
                <li><a href="<?= base_url('admin/pomodoros'); ?>"><i class="bi bi-alarm"></i> Semua Pomodoro</a></li>
                <li><a href="<?= base_url('admin/reminders'); ?>"><i class="bi bi-bell"></i> Semua Reminder</a></li>
                <li><a href="<?= base_url('admin/reports'); ?>"><i class="bi bi-clipboard-data"></i> Semua Report</a></li>
                <li><a href="<?= base_url('admin/timers'); ?>"><i class="bi bi-stopwatch"></i> Semua Timer</a></li>
            </ul>
        </li>
        <li><a href="<?= base_url('admin/members'); ?>"><i class="bi bi-person-badge"></i> Kelola Member</a></li>
        <li role="presentation" class="divider"></li>
        <?php endif; ?>
        
        <!-- Regular Menu -->
        <li><a href="<?= base_url('task'); ?>" class="sidebar-guest-redirect"><i class="bi bi-list-task"></i> List Tugas</a></li>
        <li><a href="<?= base_url('pomodoro'); ?>"><i class="bi bi-alarm"></i> Pomodoro</a></li>
        <li><a href="<?= base_url('reminder'); ?>" class="sidebar-guest-redirect"><i class="bi bi-bell"></i> Reminder</a></li>
        <li><a href="<?= base_url('report'); ?>" class="sidebar-guest-redirect"><i class="bi bi-clipboard-data"></i> Report</a></li>
        <li><a href="<?= base_url('timer'); ?>"><i class="bi bi-stopwatch"></i> Timer</a></li>
        
        <li role="presentation" class="divider"></li>
        
        <?php if (session()->get('user_id')): ?>
            <li><a href="<?= base_url('profile'); ?>"><i class="bi bi-person"></i> Profile</a></li>
            <li>
                <a href="<?= base_url('auth/logout'); ?>" style="color: #ff6b6b; font-weight: bold;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        <?php else: ?>
            <li>
                <a href="<?= base_url('auth/login'); ?>" style="color: #2ecc71; font-weight: bold;">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            </li>
            <li>
                <a href="<?= base_url('auth/register'); ?>">
                    <i class="bi bi-person-plus"></i> Register
                </a>
            </li>
        <?php endif; ?>
    </ul>
    <div class="attribution">Template by <a href="http://www.medialoot.com/item/lumino-admin-bootstrap-template/">Medialoot</a></div>
</div><!--/.sidebar-->

<script>
// Toggle submenu for admin
$(document).ready(function() {
    $('.parent > a').click(function(e) {
        e.preventDefault();
        $(this).next('ul').slideToggle();
    });
});
</script>

<?php if (!session('user_id')): ?>
<!-- Hapus script redirect guest ke login agar guest bisa akses halaman list tugas, reminder, dan report -->
<?php endif; ?> 
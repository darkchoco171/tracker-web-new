<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fokusin - Manajemen Tugas Berbasis Web</title>

<link href="/Assets/css/jquery-ui.min.css" rel="stylesheet">
<link href="/Assets/css/bootstrap.min.css" rel="stylesheet">
<link href="/Assets/css/datepicker3.css" rel="stylesheet">
<link href="/Assets/css/bootstrap-table.css" rel="stylesheet">
<link href="/Assets/css/styles.css" rel="stylesheet">
<link href="/Assets/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<link href="/Assets/css/sweetalert2.min.css" rel="stylesheet">
<link href="/Assets/css/bootstrap-icons.min.css" rel="stylesheet">
<link href="/Assets/css/main-bundle.min.css" rel="stylesheet">
<link rel="icon" type="image/x-icon" href="/logo-fokusin.ico">

<script type="text/javascript"> 
    function getkey(e){ 
        if (window.event) return window.event.keyCode; 
        else if (e) return e.which; 
        else return null; 
    } 

    function goodchars(e, goods, field){ 
        var key, keychar; 
        key = getkey(e); 
        if (key == null) return true; 
        keychar = String.fromCharCode(key); 
        if (goods.indexOf(keychar) != -1) return true; 
        if ( key==null || key==0 || key==8 || key==9 || key==27 ) return true; 
        if (key == 13) { 
            var i; 
            for (i = 0; i < field.form.elements.length; i++) 
                if (field == field.form.elements[i]) break; 
            i = (i + 1) % field.form.elements.length; 
            field.form.elements[i].focus(); 
            return false; 
        }; 
        return false; 
    } 
</script>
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
                <a class="navbar-brand" href="/"><span>Fokusin</span></a>
                
                <ul class="user-menu">
                    <li class="dropdown pull-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> 
                            <?= session()->get('fullname') ?: 'Guest' ?> 
                            <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu" role="menu">
                            <?php if (session()->get('user_id')): ?>
                                <li><a href="<?= base_url('profile') ?>"><i class="bi bi-person"></i> Profile</a></li>
                                
                                <?php if(session()->get('role') === 'admin'): ?>
                                    <li><a href="<?= base_url('member') ?>"><i class="bi bi-people"></i> Manage Users</a></li>
                                <?php endif; ?>
                                
                                <li><a href="<?= base_url('profile/edit') ?>"><i class="bi bi-gear"></i> Settings</a></li>
                                <li class="divider"></li>
                                <li>
                                    <a href="<?= base_url('auth/logout') ?>" style="color: #ff6b6b;">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </a>
                                </li>
                            <?php else: ?>
                                <li>
                                    <a href="<?= base_url('auth/login') ?>" style="color: #2ecc71; font-weight: bold;">
                                        <i class="bi bi-box-arrow-in-right"></i> Login
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('auth/register') ?>">
                                        <i class="bi bi-person-plus"></i> Register
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                </ul>
            </div>
        </div></nav>
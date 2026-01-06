<?php
require_once __DIR__ . '/../../../app/middleware/auth.php';
require_login();
$user = bs_get_current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - Dashboard Bank Sampah</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo"><i class="fas fa-leaf"></i><span>Bank Sampah</span></div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="/">Beranda</a></li>
                <li><a href="/dashboard">Dashboard</a></li>
                <li><a href="#" onclick="logout()" class="btn-login">Keluar</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header"><h3>Menu</h3></div>
            <nav class="sidebar-nav">
                <a href="/dashboard" class="nav-item"><i class="fas fa-home"></i><span>Dashboard</span></a>
                <a href="/my-waste" class="nav-item"><i class="fas fa-trash"></i><span>Sampah Saya</span></a>
                <a href="/transactions" class="nav-item"><i class="fas fa-exchange-alt"></i><span>Transaksi</span></a>
                <a href="/rewards" class="nav-item"><i class="fas fa-gift"></i><span>Reward</span></a>
                <a href="/pickup" class="nav-item"><i class="fas fa-truck"></i><span>Jemput Sampah</span></a>
                <a href="/notifications" class="nav-item active"><i class="fas fa-bell"></i><span>Notifikasi</span></a>
                <a href="/profile" class="nav-item"><i class="fas fa-user"></i><span>Profil</span></a>
                <a href="#" onclick="logout()" class="nav-item logout"><i class="fas fa-sign-out-alt"></i><span>Keluar</span></a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="page-header"><h1>Notifikasi</h1><p>Riwayat pesan dan pemberitahuan untuk akun Anda</p></div>

            <div id="notificationsList" style="margin-top:20px;">
                <p>Memuat notifikasi...</p>
            </div>
        </main>
    </div>

    <script src="/assets/js/script.js"></script>
    <script>
        async function loadNotifications(){
            try{
                const res = await fetch('/api/user/notifications.php', {credentials: 'same-origin'});
                const jr = await res.json();
                const el = document.getElementById('notificationsList');
                if (!jr.success){ el.innerHTML = '<div class="card">Tidak ada notifikasi.</div>'; return; }
                if (!jr.data || jr.data.length===0) { el.innerHTML = '<div class="card">Tidak ada notifikasi.</div>'; return; }
                let html = '';
                jr.data.forEach(n => {
                    const subj = n.subj || '';
                    const msg = n.msg || '';
                    const time = n.time || '';
                    html += `<div class="card" style="margin-bottom:10px;"><div style="font-size:12px;color:#666">${time}</div><h4 style="margin:6px 0">${subj}</h4><div>${msg}</div></div>`;
                });
                el.innerHTML = html;
            }catch(e){ document.getElementById('notificationsList').innerHTML = '<div class="card">Gagal memuat notifikasi.</div>'; }
        }
        document.addEventListener('DOMContentLoaded', loadNotifications);
    </script>
</body>
</html>

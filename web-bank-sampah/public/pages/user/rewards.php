<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reward - Dashboard Bank Sampah</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

    <?php
    // protect rewards page and show admin links in sidebar
    require_once __DIR__ . '/../../../app/middleware/auth.php';
    require_login();
    $user = bs_get_current_user();
    ?>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header"><h3>Menu</h3></div>
            <nav class="sidebar-nav">
                <a href="/dashboard" class="nav-item"><i class="fas fa-home"></i><span>Dashboard</span></a>
                <a href="/my-waste" class="nav-item"><i class="fas fa-trash"></i><span>Sampah Saya</span></a>
                <a href="/transactions" class="nav-item"><i class="fas fa-exchange-alt"></i><span>Transaksi</span></a>
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Manajemen <button class="manajemen-toggle" aria-label="Toggle Manajemen">▾</button></div>
                    <nav class="sidebar-subnav">
                        <a href="/admin/transactions" class="nav-item"><i class="fas fa-check-circle"></i><span>Kelola Laporan</span></a>
                        <a href="/admin/pickups" class="nav-item"><i class="fas fa-truck"></i><span>Kelola Penjemputan</span></a>
                        <a href="/admin/members" class="nav-item"><i class="fas fa-users"></i><span>Anggota</span></a>
                    </nav>
                </div>
                <?php endif; ?>
                <a href="/rewards" class="nav-item active"><i class="fas fa-gift"></i><span>Reward</span></a>
                <a href="/profile" class="nav-item"><i class="fas fa-user"></i><span>Profil</span></a>
                <a href="#" onclick="logout()" class="nav-item logout"><i class="fas fa-sign-out-alt"></i><span>Keluar</span></a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Reward & Hadiah</h1>
                    <p>Poin Anda saat ini: <strong>2.875 Poin</strong></p>
                </div>
            </div>

            <div class="rewards-grid">
                <div class="reward-card">
                    <div class="reward-image"><i class="fas fa-gift"></i></div>
                    <h3>Voucher Indomaret Rp 50.000</h3>
                    <p class="reward-points">500 Poin</p>
                    <p class="reward-desc">Belanja apapun di Indomaret</p>
                    <button class="btn btn-primary btn-small" onclick="claimReward('Voucher Indomaret', 500)">Tukar Poin</button>
                </div>

                <div class="reward-card">
                    <div class="reward-image"><i class="fas fa-money-bill"></i></div>
                    <h3>Uang Tunai Rp 25.000</h3>
                    <p class="reward-points">250 Poin</p>
                    <p class="reward-desc">Cair langsung ke rekening</p>
                    <button class="btn btn-primary btn-small" onclick="claimReward('Uang Tunai', 250)">Tukar Poin</button>
                </div>

                <div class="reward-card">
                    <div class="reward-image"><i class="fas fa-shopping-bag"></i></div>
                    <h3>Voucher Alfamart Rp 50.000</h3>
                    <p class="reward-points">500 Poin</p>
                    <p class="reward-desc">Belanja di Alfamart terdekat</p>
                    <button class="btn btn-primary btn-small" onclick="claimReward('Voucher Alfamart', 500)">Tukar Poin</button>
                </div>

                <div class="reward-card">
                    <div class="reward-image"><i class="fas fa-coffee"></i></div>
                    <h3>Voucher Kopi Rp 100.000</h3>
                    <p class="reward-points">1.000 Poin</p>
                    <p class="reward-desc">Nikmati kopi premium pilihan</p>
                    <button class="btn btn-primary btn-small" onclick="claimReward('Voucher Kopi', 1000)">Tukar Poin</button>
                </div>

                <div class="reward-card">
                    <div class="reward-image"><i class="fas fa-book"></i></div>
                    <h3>Buku Saku Lingkungan</h3>
                    <p class="reward-points">750 Poin</p>
                    <p class="reward-desc">Panduan hidup ramah lingkungan</p>
                    <button class="btn btn-primary btn-small" onclick="claimReward('Buku', 750)">Tukar Poin</button>
                </div>

                <div class="reward-card">
                    <div class="reward-image"><i class="fas fa-tree"></i></div>
                    <h3>Program Tanam Pohon</h3>
                    <p class="reward-points">2.000 Poin</p>
                    <p class="reward-desc">Tanam 1 pohon atas nama Anda</p>
                    <button class="btn btn-primary btn-small" onclick="claimReward('Tanam Pohon', 2000)">Tukar Poin</button>
                </div>
            </div>
        </main>
    </div>
    <div class="sidebar-backdrop" onclick="document.querySelector('.sidebar') && document.querySelector('.sidebar').classList.remove('open'); document.body.style.overflow='';"></div>

    <footer class="footer"><div class="container"><div class="footer-bottom"><p>&copy; 2024 Bank Sampah Indonesia.</p></div></div></footer>

    <script src="/assets/js/script.js"></script>
    <script src="/assets/js/dashboard.js"></script>
    <script>
        async function claimReward(name, pointsNeeded){
            if (!confirm(`Tukar hadiah "${name}" untuk ${pointsNeeded} poin?`)) return;
            const f = new FormData();
            f.append('points', pointsNeeded);
            const res = await fetch('/api/user/rewards_redeem.php', {method:'POST', body: f, credentials: 'same-origin'});
            let jr = {success:false, message:'Terjadi kesalahan'};
            try { jr = await res.json(); } catch(e){}
            if (typeof notify === 'function') notify(jr.message || 'Selesai', jr.success ? 'success' : 'error'); else alert(jr.message || 'Selesai');
            if (jr.success) refreshPoints();
        }

        async function fetchWallet(){
            try{
                const r = await fetch('/api/user/wallet.php', {credentials: 'same-origin'});
                const j = await r.json();
                return j.success ? j.data : null;
            }catch(e){return null;}
        }

        async function refreshPoints(){
            const w = await fetchWallet();
            const el = document.querySelector('.page-header p strong');
            if (w && el) el.textContent = (w.total_points || 0) + ' Poin';
        }

        document.addEventListener('DOMContentLoaded', ()=>{ refreshPoints(); });
    </script>
    <style>
        .rewards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px; }
        .reward-card { background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: var(--shadow); transition: all 0.3s ease; }
        .reward-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
        .reward-image { font-size: 48px; color: var(--primary-color); margin-bottom: 15px; }
        .reward-card h3 { color: var(--dark-color); margin: 10px 0; }
        .reward-points { color: var(--primary-color); font-weight: 600; font-size: 18px; }
        .reward-desc { color: var(--text-color); font-size: 14px; margin: 10px 0; }
    </style>
</body>
</html>

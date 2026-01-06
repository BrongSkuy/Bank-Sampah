<?php
require_once __DIR__ . '/../../../app/middleware/auth.php';
require_login('admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Kelola Member</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <i class="fas fa-leaf"></i>
                <span>Bank Sampah</span>
            </div>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="/">Beranda</a></li>
                <li class="user-profile">
                    <a href="#"><i class="fas fa-user-circle"></i> <span id="userName"><?= htmlspecialchars($user['full_name'] ?? 'User') ?></span></a>
                    <div class="dropdown-menu">
                        <a href="/dashboard">Dashboard</a>
                        <a href="/profile">Profil Saya</a>
                        <hr>
                        <a href="#" onclick="logout()">Keluar</a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

 <div class="dashboard-container">

  <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Menu</h3>
        </div>

        <nav class="sidebar-nav">
            <a href="/dashboard" class="nav-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>

            <a href="/my-waste" class="nav-item">
                <i class="fas fa-trash"></i>
                <span>Sampah Saya</span>
            </a>

            <a href="/transactions" class="nav-item">
                <i class="fas fa-exchange-alt"></i>
                <span>Transaksi</span>
            </a>

            <a href="/rewards" class="nav-item">
                <i class="fas fa-gift"></i>
                <span>Reward</span>
            </a>

            <a href="/pickup" class="nav-item">
                <i class="fas fa-truck"></i>
                <span>Jemput Sampah</span>
            </a>

            <?php if (($user['role'] ?? '') === 'admin'): ?>
            <div class="sidebar-section">
                <div class="sidebar-section-title">
                    Manajemen
                </div>
                <nav class="sidebar-subnav">
                    <a href="/admin/transactions" class="nav-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Kelola Laporan</span>
                    </a>
                    <a href="/admin/pickups" class="nav-item">
                        <i class="fas fa-truck"></i>
                        <span>Kelola Penjemputan</span>
                    </a>
                    <a href="/admin/members" class="nav-item">
                        <i class="fas fa-users"></i>
                        <span>Anggota</span>
                    </a>
                </nav>
            </div>
            <?php endif; ?>

            <a href="/profile" class="nav-item">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </a>

            <a href="#" onclick="logout()" class="nav-item logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
        </nav>
    </aside>
    
    <div class="container">
        <h1>Kelola Member</h1>

        <section style="margin-bottom:20px;">
            <h3>Tambah Member Baru</h3>
            <form id="createMemberForm">
                <input name="full_name" placeholder="Nama lengkap" required>
                <input name="email" type="email" placeholder="Email" required>
                <input name="phone" placeholder="No. Telepon (opsional)">
                <input name="city" placeholder="Kota (opsional)">
                <input name="password" type="password" placeholder="Password" required>
                <select name="role">
                    <option value="member">Member</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" class="btn btn-primary">Buat</button>
            </form>
            <div id="createMsg"></div>
        </section>

        <section>
            <h3>Daftar Member</h3>
            <table id="membersTable" class="table">
                <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Phone</th><th>City</th><th>Role</th><th>Created</th><th>Password</th><th>Aksi</th></tr></thead>
                <tbody></tbody>
            </table>

            <style>
                /* Table spacing and visual improvements for admin members */
                #membersTable { width: 100%; border-collapse: collapse; margin-top: 12px; table-layout: auto; }
                #membersTable thead th { background: #f6f8fa; padding: 10px 12px; text-align: left; color: #1f2937; border-bottom: 2px solid #e6eef6; font-weight: 700; }
                #membersTable tbody td { padding: 10px 12px; vertical-align: middle; border-bottom: 1px solid #eef2f6; color: #374151; }
                #membersTable tbody tr:hover { background: #fbfdff; }
                #membersTable .btn { padding: 6px 8px; font-size: 0.92rem; }
                #createMsg { margin-top: 8px; display: block; }
                @media (max-width: 800px) {
                    #membersTable thead th, #membersTable tbody td { padding: 8px 10px; font-size: 0.92rem; }
                }
            </style>
        </section>
    </div>

    <script>
    const createdPasswords = {};
    let _isLoading = false;
    let _editingId = null;
    async function loadMembers(){
        if (_isLoading || _editingId) return; // avoid overlapping loads or overwrite while editing
        _isLoading = true;
        const tbody = document.querySelector('#membersTable tbody');
        tbody.innerHTML = '<tr><td colspan="9">Memuat...</td></tr>';
        try{
            console.log('[admin_members] loading members...');
            const res = await fetch('/api/admin/members.php', {headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin'});
            console.log('[admin_members] response status', res.status);
            if (!res.ok) {
                const txt = await res.text();
                console.error('[admin_members] failed load', res.status, txt);
                tbody.innerHTML = `<tr><td colspan="9">Gagal memuat anggota: ${res.status} ${res.statusText} - ${txt}</td></tr>`;
                return;
            }
            let data;
            try { data = await res.json(); } catch(parseErr) { console.error('JSON parse error', parseErr); tbody.innerHTML = `<tr><td colspan="9">Response JSON tidak valid</td></tr>`; return; }
            console.log('[admin_members] data', data);
            tbody.innerHTML = '';
            if (!data.success) { tbody.innerHTML = `<tr><td colspan="9">${data.message || 'Error'}</td></tr>`; return; }
            if (!Array.isArray(data.data) || data.data.length === 0) { tbody.innerHTML = '<tr><td colspan="9">Tidak ada anggota.</td></tr>'; return; }
        data.data.forEach(m => {
            const tr = document.createElement('tr');
            const pwdCellId = `pwd-${m.id}`;
            const pwdVal = createdPasswords[m.id] ? createdPasswords[m.id] : '';
            const pwdDisplay = pwdVal ? `<span id="${pwdCellId}" data-hidden="1">${'*'.repeat(Math.max(6,String(pwdVal).length))}</span> <button class="btn btn-link btn-sm toggle-pwd" data-target="${pwdCellId}" data-val="${encodeURIComponent(pwdVal)}">Show</button>` : '—';
            const created = m.created_at ? new Date(m.created_at).toLocaleString() : '';
            tr.innerHTML = `<td>${m.id}</td><td>${m.full_name}</td><td>${m.email}</td><td>${m.phone || ''}</td><td>${m.city || ''}</td><td>${m.role}</td><td>${created}</td><td style="white-space:nowrap">${pwdDisplay}</td><td>
                <button data-id="${m.id}" class="btn btn-secondary btn-edit">Edit</button>
                <button data-id="${m.id}" class="btn btn-danger btn-delete">Hapus</button>
            </td>`;
            tbody.appendChild(tr);
        });
        } catch (err) {
            console.error('[admin_members] unexpected error', err);
            tbody.innerHTML = `<tr><td colspan="9">Error: ${err.message || 'unexpected'}</td></tr>`;
        } finally {
            _isLoading = false;
        }
        document.querySelectorAll('.btn-delete').forEach(b=>b.addEventListener('click', async e=>{
            if (!confirm('Hapus member ini?')) return;
            const id = e.target.dataset.id;
            const form = new FormData(); form.append('action','delete'); form.append('id',id);
            try{
                const r = await fetch('/api/admin/members.php',{method:'POST',body:form, credentials: 'same-origin'});
                const jr = await r.json();
                if (typeof notify === 'function') notify(jr.message || 'Selesai', jr.success ? 'success' : 'error'); else alert(jr.message || 'Selesai');
                // remove row immediately on success
                if (jr.success) {
                    const row = e.target.closest('tr'); if (row) row.remove();
                } else {
                    loadMembers();
                }
            }catch(err){
                if (typeof notify === 'function') notify('Gagal menghubungi server','error'); else alert('Gagal menghubungi server');
            }
        }));

        document.querySelectorAll('.toggle-pwd').forEach(b=>b.addEventListener('click', e=>{
            const btn = e.currentTarget; const tid = btn.getAttribute('data-target'); const val = decodeURIComponent(btn.getAttribute('data-val') || '');
            const el = document.getElementById(tid);
            if (!el) return;
            const hidden = el.getAttribute('data-hidden') === '1';
            if (hidden) { el.textContent = val; el.setAttribute('data-hidden','0'); btn.textContent = 'Hide'; }
            else { el.textContent = '*'.repeat(Math.max(6,String(val).length)); el.setAttribute('data-hidden','1'); btn.textContent = 'Show'; }
        }));

        // attach edit handlers
        document.querySelectorAll('.btn-edit').forEach(b=>b.addEventListener('click', async e=>{
            const id = e.target.dataset.id;
            // find the row and current values
            const row = e.target.closest('tr');
            const cells = row.querySelectorAll('td');
            const currentName = cells[1].textContent.trim();
            const currentEmail = cells[2].textContent.trim();
            const currentRole = cells[5].textContent.trim();
            const currentPhone = cells[3].textContent.trim();
            const currentCity = cells[4].textContent.trim();
            // simple prompt-based edit flow
            _editingId = id;
            try{
                const newName = prompt('Nama lengkap', currentName);
                if (newName === null) return;
                const newEmail = prompt('Email', currentEmail);
                if (newEmail === null) return;
                const newPhone = prompt('No. Telepon (kosongkan untuk tidak mengubah)', currentPhone) || '';
                const newCity = prompt('Kota (kosongkan untuk tidak mengubah)', currentCity) || '';
                const newRole = prompt('Role (member/admin)', currentRole) || currentRole;
                const newPassword = prompt('Password baru (kosongkan jika tidak ingin mengubah)', '');
                const form = new FormData(); form.append('action','update'); form.append('id', id);
                form.append('full_name', newName); form.append('email', newEmail); form.append('role', newRole);
                if (newPhone) form.append('phone', newPhone);
                if (newCity) form.append('city', newCity);
                if (newPassword) form.append('password', newPassword);
                const r = await fetch('/api/admin/members.php',{method:'POST', body: form, credentials: 'same-origin'});
                const jr = await r.json();
                if (typeof notify === 'function') notify(jr.message || 'Selesai', jr.success ? 'success' : 'error'); else alert(jr.message || 'Selesai');
                if (jr.success) {
                    // update local createdPasswords if password was returned or we set it locally
                    if (jr.user_id && newPassword) createdPasswords[jr.user_id] = newPassword;
                    loadMembers();
                }
            }catch(err){
                if (typeof notify === 'function') notify('Gagal menghubungi server','error'); else alert('Gagal menghubungi server');
            } finally { _editingId = null; }
        }));
    }

    document.getElementById('createMemberForm').addEventListener('submit', async (e)=>{
        e.preventDefault();
        const fullName = e.target.full_name.value;
        const email = e.target.email.value;
        const password = e.target.password.value;
        const role = e.target.role.value;
        const f = new FormData(); f.append('action','create'); f.append('full_name', fullName); f.append('email', email); f.append('password', password); f.append('role', role);
        const r = await fetch('/api/admin/members.php',{method:'POST',body:f, credentials: 'same-origin'}); const jr = await r.json();
        document.getElementById('createMsg').textContent = jr.message || '';
        if (jr.success) {
            if (jr.user_id) createdPasswords[jr.user_id] = password;
            e.target.reset(); loadMembers();
        }
    });

    loadMembers();
    // polling for realtime updates every 5 seconds
    setInterval(()=>{ loadMembers(); }, 5000);
    </script>
    <script src="/assets/js/script.js"></script>
    <script src="/assets/js/dashboard.js"></script>
</body>
</html>

<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - Bank Sampah</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/auth.css">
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
                <li><a href="/about">Tentang Kami</a></li>
                <li><a href="/services">Layanan</a></li>
                <li><a href="/members">Member</a></li>
                <li><a href="/contact">Kontak</a></li>
                <li><a href="/login" class="active">Masuk</a></li>
            </ul>
        </div>
    </nav>

    <!-- Auth Container -->
    <div class="auth-container">
        <?php if ($flashSuccess): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if ($flashError): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>
        <div class="auth-wrapper">
            <!-- Login Form -->
            <div class="auth-form login-form" id="loginForm">
                <div class="auth-header">
                    <h2>Masuk ke Akun Anda</h2>
                    <p>Selamat datang kembali di Bank Sampah</p>
                </div>

                <form class="form" id="loginFormElement" action="/login" method="POST">
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="loginEmail" name="email" placeholder="Masukkan email Anda" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="loginPassword" name="password" placeholder="Masukkan password" required>
                            <span class="toggle-password" onclick="togglePassword('loginPassword')">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" id="rememberMe" name="rememberMe">
                        <label for="rememberMe">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-login-submit">Masuk</button>
                </form>

                <div class="auth-footer">
                    <p>Belum punya akun? <a href="#" onclick="toggleForms()">Daftar di sini</a></p>
                    <a href="#" class="forgot-password">Lupa password?</a>
                </div>
            </div>

            <!-- Register Form -->
                <div class="auth-form register-form" id="registerForm" style="display: none;">
                <div class="auth-header">
                    <h2>Buat Akun Baru</h2>
                    <p>Bergabunglah dengan gerakan sampah kami</p>
                </div>

                <form class="form" id="registerFormElement" action="/api/auth/register.php" method="POST">
                    <div class="form-group">
                        <label for="fullName">Nama Lengkap</label>
                        <div class="input-group">
                            <i class="fas fa-user"></i>
                            <input type="text" id="fullName" name="fullName" placeholder="Nama lengkap Anda" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="registerEmail">Email</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="registerEmail" name="email" placeholder="Masukkan email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor Telepon</label>
                        <div class="input-group">
                            <i class="fas fa-phone"></i>
                            <input type="tel" id="phone" name="phone" placeholder="0812-3456-7890" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Alamat</label>
                        <div class="input-group">
                            <i class="fas fa-map-marker-alt"></i>
                            <textarea id="address" name="address" placeholder="Alamat lengkap Anda" rows="3" required></textarea>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">Kota</label>
                            <div class="input-group">
                                <i class="fas fa-city"></i>
                                <input type="text" id="city" name="city" placeholder="Kota Anda" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="zipCode">Kode Pos</label>
                            <div class="input-group">
                                <i class="fas fa-mail-bulk"></i>
                                <input type="text" id="zipCode" name="zipCode" placeholder="12345" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="registerPassword">Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="registerPassword" name="password" placeholder="Minimal 8 karakter" required>
                            <span class="toggle-password" onclick="togglePassword('registerPassword')">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Konfirmasi Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Ulangi password" required>
                            <span class="toggle-password" onclick="togglePassword('confirmPassword')">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" id="agreeTerms" name="agreeTerms" required>
                        <label for="agreeTerms">Saya setuju dengan <a href="#">Syarat & Ketentuan</a></label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-login-submit">Daftar</button>
                </form>

                <div class="auth-footer">
                    <p>Sudah punya akun? <a href="#" onclick="toggleForms()">Masuk di sini</a></p>
                </div>
            </div>
        </div>

        <!-- Success Modal -->
        <div id="successModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <i class="fas fa-check-circle"></i>
                <h2 id="modalTitle">Selamat!</h2>
                <p id="modalMessage">Akun Anda berhasil dibuat. Anda akan dialihkan ke dashboard.</p>
                <button class="btn btn-primary" onclick="redirectToDashboard()">Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Tentang Bank Sampah</h4>
                    <p>Platform untuk mengubah sampah menjadi sumber daya berharga.</p>
                </div>
                <div class="footer-section">
                    <h4>Kontak Cepat</h4>
                    <p>
                        <i class="fas fa-phone"></i> +62 XXX-XXXX-XXXX<br>
                        <i class="fas fa-envelope"></i> info@banksampah.id
                    </p>
                </div>
                <div class="footer-section">
                    <h4>Ikuti Kami</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Bank Sampah Indonesia. Semua Hak Dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="/assets/js/script.js"></script>
    <script src="/assets/js/auth.js"></script>
</body>
</html>

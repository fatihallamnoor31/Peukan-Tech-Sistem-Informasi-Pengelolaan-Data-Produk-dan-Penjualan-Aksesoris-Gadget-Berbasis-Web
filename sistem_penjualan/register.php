<?php
require 'koneksi.php';

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = ($_POST['role'] === 'penjual') ? 'penjual' : 'pembeli';
    $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (nama, email, password, role, alamat, no_hp) 
                  VALUES ('$nama', '$email', '$password', '$role', '$alamat', '$no_hp')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
            exit;
        }
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar — Peukan Tech</title><link rel="icon" href="assets/logo.png"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/peukan.css"></head>
<body class="auth-shell d-flex align-items-center py-4"><div class="container"><div class="row justify-content-center"><div class="col-lg-9"><div class="auth-card overflow-hidden"><div class="row g-0"><div class="col-md-5 auth-aside p-4 p-lg-5 d-flex flex-column justify-content-center"><img src="assets/logo.png" class="brand-logo mb-4" alt="Peukan Tech"><div class="eyebrow">Join the ecosystem</div><h2 class="mt-2">Bangun pengalaman belanja tech yang lebih seru.</h2><p class="text-white-50">Daftar sebagai pembeli atau penjual dan mulai terhubung dengan komunitas Peukan Tech.</p></div><div class="col-md-7"><div class="p-4 p-lg-5"><div class="eyebrow">Peukan Tech account</div><h3 class="mb-1">Buat akun baru</h3><p class="text-muted small mb-4">Lengkapi data berikut untuk memulai.</p>
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-2">
                            <label>Nama Lengkap / Nama Toko</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Daftar Sebagai</label>
                            <select name="role" class="form-select" required>
                                <option value="pembeli">Pembeli</option>
                                <option value="penjual">Penjual</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required></textarea>
                        </div>
                        <button type="submit" name="register" class="btn btn-violet w-100"><i class="bi bi-person-plus me-2"></i>Daftar Sekarang</button>
                    </form>
                    <p class="text-center mt-3 mb-0 small">Sudah punya akun? <a href="login.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</div></div></div></div></div></div></body></html>

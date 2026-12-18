<?php
require 'koneksi.php';

if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama']    = $row['nama'];
            $_SESSION['role']    = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: admin/index.php");
            } elseif ($row['role'] === 'penjual') {
                header("Location: penjual/index.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }
    $error = "Email atau password salah!";
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login — Peukan Tech</title><link rel="icon" href="assets/logo.png"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/peukan.css"></head>
<body class="auth-shell d-flex align-items-center py-4"><div class="container"><div class="row justify-content-center"><div class="col-lg-9"><div class="auth-card overflow-hidden"><div class="row g-0"><div class="col-md-5 auth-aside p-4 p-lg-5 d-flex flex-column justify-content-center"><img src="assets/logo.png" class="brand-logo mb-4" alt="Peukan Tech"><div class="eyebrow">Welcome back</div><h2 class="mt-2">Masuk dan lanjutkan setup terbaikmu.</h2><p class="text-white-50">Kelola belanja gadget, periferal, dan audio favorit dalam satu tempat.</p></div><div class="col-md-7"><div class="p-4 p-lg-5"><div class="eyebrow">Peukan Tech account</div><h3 class="mb-1">Login ke akun</h3><p class="text-muted small mb-4">Gunakan email dan password yang terdaftar.</p>
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-violet w-100"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</button>
                    </form>
                    <p class="text-center mt-3 mb-0 small">
                        Belum punya akun? <a href="register.php">Daftar di sini</a><br>
                        <a href="index.php" class="text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</div></div></div></div></div></div></body></html>

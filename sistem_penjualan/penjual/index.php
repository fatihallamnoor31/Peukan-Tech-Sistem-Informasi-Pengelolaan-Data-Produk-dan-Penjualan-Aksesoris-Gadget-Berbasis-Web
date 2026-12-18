<?php
require '../koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../login.php");
    exit;
}

$penjual_id = (int)$_SESSION['user_id'];

// Proses Tambah Produk + Upload Gambar
if (isset($_POST['tambah_produk'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $category_id = (int)$_POST['category_id'];
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $nama_file = $_FILES['gambar']['name'];
    $tmp_file  = $_FILES['gambar']['tmp_name'];
    $ukuran    = $_FILES['gambar']['size'];
    $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $valid_ext = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ekstensi, $valid_ext)) {
        $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP!";
    } elseif ($ukuran > 2000000) {
        $error = "Ukuran gambar maksimal 2 MB!";
    } else {
        if (!is_dir('../assets/uploads')) {
            mkdir('../assets/uploads', 0777, true);
        }
        $nama_baru = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $nama_file);
        move_uploaded_file($tmp_file, '../assets/uploads/' . $nama_baru);

        $q = "INSERT INTO products (user_id, category_id, nama_produk, harga, stok, deskripsi, gambar)
              VALUES ($penjual_id, $category_id, '$nama_produk', $harga, $stok, '$deskripsi', '$nama_baru')";
        mysqli_query($conn, $q);
        header("Location: index.php");
        exit;
    }
}

// Proses Hapus Produk
if (isset($_GET['hapus'])) {
    $id_produk = (int)$_GET['hapus'];
    $cek = mysqli_query($conn, "SELECT gambar FROM products WHERE id = $id_produk AND user_id = $penjual_id");
    if ($row = mysqli_fetch_assoc($cek)) {
        @unlink("../assets/uploads/" . $row['gambar']);
        mysqli_query($conn, "DELETE FROM products WHERE id = $id_produk AND user_id = $penjual_id");
    }
    header("Location: index.php");
    exit;
}

// Proses Update Status Pesanan
if (isset($_POST['ubah_status'])) {
    $trx_id = (int)$_POST['transaction_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE transactions SET status = '$status' WHERE id = $trx_id");
    header("Location: index.php");
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM categories");
$produk_saya = mysqli_query($conn, "SELECT p.*, c.nama_kategori FROM products p JOIN categories c ON p.category_id = c.id WHERE p.user_id = $penjual_id ORDER BY p.id DESC");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Peukan Tech — Dashboard Penjual</title><link rel="icon" href="../assets/logo.png"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/peukan.css"></head>
<body><nav class="navbar navbar-tech navbar-dark py-3"><div class="container"><a class="navbar-brand d-flex align-items-center gap-2" href="../index.php"><img src="../assets/logo.png" class="brand-logo" alt="Peukan Tech"><span>Peukan Tech <small class="text-white-50">/ Seller</small></span></a>
        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-shop me-1"></i>Katalog</a><a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<main class="container py-4"><div class="mb-4"><div class="eyebrow">Seller workspace</div><h1 class="mb-1">Dashboard Toko</h1><p class="text-muted mb-0">Kelola produk dan pesanan masuk, <?= htmlspecialchars($_SESSION['nama']) ?>.</p></div>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Tambah Produk -->
        <div class="col-md-4">
            <div class="card table-card"><div class="card-header bg-white border-0 pt-4 px-4"><h5 class="section-title mb-0">Tambah Produk</h5></div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-2">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label>Kategori</label>
                            <select name="category_id" class="form-select form-select-sm" required>
                                <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                                    <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col">
                                <label>Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control form-control-sm" min="100" required>
                            </div>
                            <div class="col">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control form-control-sm" min="1" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control form-control-sm" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Foto Produk (Maks 2MB)</label>
                            <div class="preview-box mb-2" id="preview"><span class="text-muted small"><i class="bi bi-image me-1"></i>Preview foto produk</span></div><input type="file" name="gambar" id="gambar" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" required>
                        </div>
                        <button type="submit" name="tambah_produk" class="btn btn-violet btn-sm w-100"><i class="bi bi-cloud-arrow-up me-1"></i>Simpan Produk</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Produk Milik Penjual -->
        <div class="col-md-8">
            <div class="card table-card"><div class="card-header bg-white border-0 pt-4 px-4"><h5 class="section-title mb-0">Daftar Produk Saya</h5></div>
                <div class="card-body table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <tr><th>Foto</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
                        <?php while ($p = mysqli_fetch_assoc($produk_saya)): ?>
                        <tr>
                            <td><img src="../assets/uploads/<?= htmlspecialchars($p['gambar']) ?>" width="55" height="55" style="object-fit:cover;"></td>
                            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td><?= htmlspecialchars($p['nama_kategori']) ?></td>
                            <td><?= rupiah($p['harga']) ?></td>
                            <td><?= $p['stok'] ?></td>
                            <td>
                                <a href="edit_produk.php?id=<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm py-0"><i class="bi bi-pencil"></i></a>
                                <a href="?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="btn btn-outline-danger btn-sm py-0"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </div>

        <!-- Daftar Pesanan Masuk -->
        <div class="col-12">
            <div class="card table-card"><div class="card-header bg-white border-0 pt-4 px-4"><h5 class="section-title mb-0">Pesanan Masuk</h5></div>
                <div class="card-body table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <tr><th>Kode TRX</th><th>Pembeli & Alamat</th><th>Produk Dipesan</th><th>Jumlah</th><th>Subtotal</th><th>Status</th></tr>
                        <?php
                        $pesanan = mysqli_query($conn, "SELECT t.id AS trx_id, t.kode_transaksi, t.status, u.nama AS pembeli, u.alamat, p.nama_produk, td.jumlah, td.subtotal
                                                        FROM transaction_details td
                                                        JOIN transactions t ON td.transaction_id = t.id
                                                        JOIN products p ON td.product_id = p.id
                                                        JOIN users u ON t.pembeli_id = u.id
                                                        WHERE p.user_id = $penjual_id ORDER BY t.id DESC");
                        while ($ps = mysqli_fetch_assoc($pesanan)): ?>
                        <tr>
                            <td><?= $ps['kode_transaksi'] ?></td>
                            <td><strong><?= htmlspecialchars($ps['pembeli']) ?></strong><br><small><?= htmlspecialchars($ps['alamat']) ?></small></td>
                            <td><?= htmlspecialchars($ps['nama_produk']) ?></td>
                            <td><?= $ps['jumlah'] ?></td>
                            <td><?= rupiah($ps['subtotal']) ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="transaction_id" value="<?= $ps['trx_id'] ?>">
                                    <select name="status" class="form-select form-select-sm">
                                        <?php foreach (['Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai'] as $st): ?>
                                            <option value="<?= $st ?>" <?= ($ps['status'] === $st) ? 'selected' : '' ?>><?= $st ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="ubah_status" class="btn btn-violet btn-sm"><i class="bi bi-check2"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
<script>document.getElementById('gambar')?.addEventListener('change', function(e){const f=e.target.files[0], box=document.getElementById('preview');if(f){box.innerHTML='<img alt="Preview">';box.querySelector('img').src=URL.createObjectURL(f);}});</script></main><footer class="py-4 mt-4"><div class="container small">Peukan Tech Seller Workspace · Grow your tech store.</div></footer>
</body>
</html>

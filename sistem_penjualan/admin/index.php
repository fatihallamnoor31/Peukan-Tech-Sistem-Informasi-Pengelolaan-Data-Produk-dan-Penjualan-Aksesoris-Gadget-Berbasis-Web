<?php
require '../koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Tambah Kategori
if (isset($_POST['tambah_kategori'])) {
    $nama_kat = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "INSERT INTO categories (nama_kategori) VALUES ('$nama_kat')");
    header("Location: index.php");
    exit;
}

// Hapus Kategori
if (isset($_GET['hapus_kategori'])) {
    $id = (int)$_GET['hapus_kategori'];
    mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Hapus User
if (isset($_GET['hapus_user'])) {
    $id = (int)$_GET['hapus_user'];
    if ($id !== (int)$_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    }
    header("Location: index.php");
    exit;
}

// Hapus Produk Pelanggaran
if (isset($_GET['hapus_produk'])) {
    $id = (int)$_GET['hapus_produk'];
    $q = mysqli_query($conn, "SELECT gambar FROM products WHERE id = $id");
    if ($row = mysqli_fetch_assoc($q)) {
        @unlink("../assets/uploads/" . $row['gambar']);
    }
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: index.php");
    exit;
}

$total_user  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM users"))['jml'];
$total_prod  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM products"))['jml'];
$total_trx   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM transactions"))['jml'];
$total_omzet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) AS tot FROM transactions"))['tot'] ?? 0;
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Peukan Tech — Dashboard Admin</title><link rel="icon" href="../assets/logo.png"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/peukan.css"></head>
<body><nav class="navbar navbar-tech navbar-dark py-3"><div class="container"><a class="navbar-brand d-flex align-items-center gap-2" href="../index.php"><img src="../assets/logo.png" class="brand-logo" alt="Peukan Tech"><span>Peukan Tech <small class="text-white-50">/ Admin</small></span></a>
        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-shop me-1"></i>Katalog</a><a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<main class="container py-4"><div class="mb-4"><div class="eyebrow">Control center</div><h1 class="mb-1">Dashboard Admin</h1><p class="text-muted mb-0">Halo, <?= htmlspecialchars($_SESSION['nama']) ?>. Pantau ekosistem Peukan Tech.</p></div>
    <!-- Ringkasan Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="card stat-card cyan p-3 shadow-sm"><i class="bi bi-people fs-3"></i><h6 class="mt-2 mb-0">Total Pengguna</h6><h3><?= $total_user ?></h3></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card stat-card violet p-3 shadow-sm"><i class="bi bi-box-seam fs-3"></i><h6 class="mt-2 mb-0">Total Produk</h6><h3><?= $total_prod ?></h3></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card stat-card pink p-3 shadow-sm"><i class="bi bi-receipt fs-3"></i><h6 class="mt-2 mb-0">Total Transaksi</h6><h3><?= $total_trx ?></h3></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card stat-card green p-3 shadow-sm"><i class="bi bi-cash-stack fs-3"></i><h6 class="mt-2 mb-0">Total Omzet</h6><h4><?= rupiah($total_omzet) ?></h4></div></div>
    </div>

    <div class="row g-4">
        <!-- Kelola Kategori -->
        <div class="col-md-4">
            <div class="card table-card"><div class="card-header bg-white border-0 pt-4 px-4"><h5 class="section-title mb-0">Kelola Kategori</h5></div>
                <div class="card-body">
                    <form method="POST" class="d-flex gap-2 mb-3">
                        <input type="text" name="nama_kategori" class="form-control form-control-sm" placeholder="Nama kategori baru" required>
                        <button type="submit" name="tambah_kategori" class="btn btn-primary btn-sm">Tambah</button>
                    </form>
                    <table class="table table-sm table-bordered mb-0">
                        <tr><th>Kategori</th><th>Aksi</th></tr>
                        <?php $kat = mysqli_query($conn, "SELECT * FROM categories"); while ($k = mysqli_fetch_assoc($kat)): ?>
                        <tr>
                            <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
                            <td><a href="?hapus_kategori=<?= $k['id'] ?>" onclick="return confirm('Hapus kategori ini?')" class="btn btn-outline-danger btn-sm py-0"><i class="bi bi-trash"></i></a></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kelola Users -->
        <div class="col-md-8">
            <div class="card table-card"><div class="card-header bg-white border-0 pt-4 px-4"><h5 class="section-title mb-0">Daftar Pengguna</h5></div>
                <div class="card-body table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <tr><th>Nama</th><th>Email</th><th>Role</th><th>No HP</th><th>Aksi</th></tr>
                        <?php $users = mysqli_query($conn, "SELECT * FROM users"); while ($u = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['nama']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= $u['role'] ?></span></td>
                            <td><?= htmlspecialchars($u['no_hp']) ?></td>
                            <td>
                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                    <a href="?hapus_user=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini?')" class="btn btn-outline-danger btn-sm py-0"><i class="bi bi-trash"></i></a>
                                <?php else: ?>
                                    <span class="text-muted small">Aktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pantau Semua Produk -->
        <div class="col-12">
            <div class="card table-card"><div class="card-header bg-white border-0 pt-4 px-4"><h5 class="section-title mb-0">Monitoring Produk</h5></div>
                <div class="card-body table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <tr><th>Gambar</th><th>Produk</th><th>Kategori</th><th>Penjual</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
                        <?php 
                        $prods = mysqli_query($conn, "SELECT p.*, c.nama_kategori, u.nama AS penjual FROM products p JOIN categories c ON p.category_id=c.id JOIN users u ON p.user_id=u.id");
                        while ($pr = mysqli_fetch_assoc($prods)): ?>
                        <tr>
                            <td><img src="../assets/uploads/<?= htmlspecialchars($pr['gambar']) ?>" width="50"></td>
                            <td><?= htmlspecialchars($pr['nama_produk']) ?></td>
                            <td><?= htmlspecialchars($pr['nama_kategori']) ?></td>
                            <td><?= htmlspecialchars($pr['penjual']) ?></td>
                            <td><?= rupiah($pr['harga']) ?></td>
                            <td><?= $pr['stok'] ?></td>
                            <td><a href="?hapus_produk=<?= $pr['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Hapus</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </div>

        <!-- Laporan Transaksi -->
        <div class="col-12">
            <div class="card table-card">
                <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                    <span>Laporan Transaksi Penjualan</span>
                    <button onclick="window.print()" class="btn btn-violet btn-sm no-print"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <tr><th>Kode Transaksi</th><th>Pembeli</th><th>Tanggal</th><th>Total Bayar</th><th>Status</th></tr>
                        <?php 
                        $trxs = mysqli_query($conn, "SELECT t.*, u.nama AS pembeli FROM transactions t JOIN users u ON t.pembeli_id=u.id ORDER BY t.id DESC");
                        while ($t = mysqli_fetch_assoc($trxs)): ?>
                        <tr>
                            <td><?= $t['kode_transaksi'] ?></td>
                            <td><?= htmlspecialchars($t['pembeli']) ?></td>
                            <td><?= $t['tanggal_transaksi'] ?></td>
                            <td><?= rupiah($t['total_harga']) ?></td>
                            <td><span class="badge bg-primary"><?= $t['status'] ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main><footer class="py-4 mt-4"><div class="container small">Peukan Tech Admin Console · Data management & sales insights.</div></footer>
</body>
</html>

<?php
require 'koneksi.php';

// Filter & Pencarian
$where = "WHERE p.stok > 0";
if (!empty($_GET['cari'])) {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    $where .= " AND p.nama_produk LIKE '%$cari%'";
}
if (!empty($_GET['kategori'])) {
    $kat = (int)$_GET['kategori'];
    $where .= " AND p.category_id = $kat";
}

$produk = mysqli_query($conn, "SELECT p.*, c.nama_kategori, u.nama AS nama_penjual 
                               FROM products p 
                               JOIN categories c ON p.category_id = c.id 
                               JOIN users u ON p.user_id = u.id 
                               $where ORDER BY p.id DESC");
$kategori = mysqli_query($conn, "SELECT * FROM categories");
$jml_keranjang = isset($_SESSION['keranjang']) ? array_sum($_SESSION['keranjang']) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peukan Tech — Katalog Aksesoris Gadget & Audio</title><link rel="icon" href="assets/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/peukan.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-tech navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><img src="assets/logo.png" class="brand-logo" alt="Peukan Tech"><span>Peukan Tech</span></a>
        <div class="d-flex align-items-center gap-2">
            <?php if (!isset($_SESSION['role'])): ?>
                <a href="login.php" class="btn btn-light btn-sm">Login</a>
                <a href="register.php" class="btn btn-outline-light btn-sm">Register</a>
            <?php elseif ($_SESSION['role'] === 'pembeli'): ?>
                <a href="pembeli/keranjang.php" class="btn btn-cyan btn-sm">
                    <i class="bi bi-bag me-1"></i>Keranjang (<?= $jml_keranjang ?>)
                </a>
                <a href="pembeli/riwayat.php" class="btn btn-outline-light btn-sm"><i class="bi bi-receipt me-1"></i>Riwayat</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
            <?php elseif ($_SESSION['role'] === 'penjual'): ?>
                <a href="penjual/index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
            <?php elseif ($_SESSION['role'] === 'admin'): ?>
                <a href="admin/index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-grid me-1"></i>Dashboard</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<section class="hero-tech py-5"><div class="container py-lg-4"><div class="row align-items-center"><div class="col-lg-8"><div class="eyebrow mb-3">Digital gear marketplace</div><h1 class="hero-title">Upgrade your setup with <span class="text-gradient">Peukan Tech</span></h1><p class="lead text-white-50 mb-0">Pusat aksesoris gadget, periferal setup & audio IEM pilihan untuk kebutuhan harianmu.</p></div><div class="col-lg-4 text-lg-end mt-4 mt-lg-0"><i class="bi bi-headphones fs-1 text-gradient"></i><i class="bi bi-keyboard fs-1 text-gradient ms-3"></i></div></div></div></section>
<main class="container pb-5">
    <form method="GET" class="card floating-panel p-3 mb-5"><div class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input type="text" name="cari" class="form-control border-start-0" placeholder="Cari nama produk..." value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>"></div>
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">-- Semua Kategori --</option>
                <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                    <option value="<?= $k['id'] ?>" <?= (($_GET['kategori'] ?? '') == $k['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-violet w-100"><i class="bi bi-sliders me-1"></i>Filter</button>
            <a href="index.php" class="btn btn-light border"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </div></form>

    <!-- Daftar Produk -->
    <div class="d-flex justify-content-between align-items-center mb-3"><div><div class="eyebrow">Curated for you</div><h2 class="section-title mb-0">Produk pilihan</h2></div><span class="text-muted small"><i class="bi bi-box-seam me-1"></i>Ready stock</span></div><div class="row g-4">
        <?php if (mysqli_num_rows($produk) === 0): ?>
            <div class="col-12"><div class="alert alert-info">Produk tidak ditemukan.</div></div>
        <?php endif; ?>
        <?php while ($p = mysqli_fetch_assoc($produk)): ?>
            <div class="col-sm-6 col-lg-3"><div class="card h-100 product-card shadow-sm">
                    <div class="product-image-wrap"><img src="assets/uploads/<?= htmlspecialchars($p['gambar']) ?>" class="product-image" alt="<?= htmlspecialchars($p['nama_produk']) ?>"></div>
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-cyan mb-2 align-self-start"><i class="bi bi-tag me-1"></i><?= htmlspecialchars($p['nama_kategori']) ?></span>
                        <h5 class="card-title mb-1"><?= htmlspecialchars($p['nama_produk']) ?></h5>
                        <p class="price mb-2"><?= rupiah($p['harga']) ?></p>
                        <small class="text-muted mb-3"><i class="bi bi-box me-1"></i><?= $p['stok'] ?> stok <span class="mx-1">•</span><i class="bi bi-shop me-1"></i><?= htmlspecialchars($p['nama_penjual']) ?></small>
                        <p class="small text-muted flex-grow-1"><?= htmlspecialchars(substr($p['deskripsi'], 0, 70)) ?>...</p>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'pembeli'): ?>
                            <a href="pembeli/keranjang.php?aksi=tambah&id=<?= $p['id'] ?>" class="btn btn-violet btn-sm w-100"><i class="bi bi-cart-plus me-1"></i>Tambah ke Keranjang</a>
                        <?php elseif (!isset($_SESSION['role'])): ?>
                            <a href="login.php" class="btn btn-outline-dark btn-sm w-100"><i class="bi bi-lock me-1"></i>Login untuk Membeli</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div></main>
<footer class="py-4"><div class="container d-flex justify-content-between small"><span><strong class="text-white">Peukan Tech</strong> — gadget & audio essentials.</span><span>© <?= date('Y') ?> Peukan Tech</span></div></footer>
</body>
</html>

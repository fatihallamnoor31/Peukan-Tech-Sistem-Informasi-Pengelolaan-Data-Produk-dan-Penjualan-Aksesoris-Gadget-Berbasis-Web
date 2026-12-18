<?php
require '../koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pembeli') {
    header("Location: ../login.php");
    exit;
}

$pembeli_id = (int)$_SESSION['user_id'];
$transaksi = mysqli_query($conn, "SELECT * FROM transactions WHERE pembeli_id = $pembeli_id ORDER BY id DESC");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Peukan Tech — Riwayat Transaksi</title><link rel="icon" href="../assets/logo.png"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/peukan.css"></head>
<body><nav class="navbar navbar-tech navbar-dark py-3"><div class="container"><a class="navbar-brand d-flex align-items-center gap-2" href="../index.php"><img src="../assets/logo.png" class="brand-logo" alt="Peukan Tech"><span>Peukan Tech <small class="text-white-50">/ Riwayat</small></span></a>
        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-shop me-1"></i>Katalog</a><a href="keranjang.php" class="btn btn-cyan btn-sm"><i class="bi bi-bag me-1"></i>Keranjang</a><a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<main class="container py-4"><div class="mb-4"><div class="eyebrow">Order archive</div><h1>Riwayat Transaksi</h1><p class="text-muted">Pantau status dan detail pesananmu di Peukan Tech.</p></div>
    <?php if (mysqli_num_rows($transaksi) === 0): ?>
        <div class="alert alert-info">Belum ada riwayat transaksi.</div>
    <?php endif; ?>

    <?php while ($t = mysqli_fetch_assoc($transaksi)): ?>
        <div class="card invoice-card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2 text-primary"></i><strong><?= $t['kode_transaksi'] ?></strong><small class="text-muted ms-2"><?= $t['tanggal_transaksi'] ?></small></span>
                <?php $status_class = ['Menunggu Konfirmasi'=>'status-menunggu','Diproses'=>'status-diproses','Dikirim'=>'status-dikirim','Selesai'=>'status-selesai'][$t['status']] ?? 'status-diproses'; ?><span class="status <?= $status_class ?>"><i class="bi bi-truck me-1"></i><?= $t['status'] ?></span>
            </div>
            <div class="card-body">
                <ul class="mb-2">
                    <?php
                    $tid = $t['id'];
                    $detail = mysqli_query($conn, "SELECT td.*, p.nama_produk FROM transaction_details td JOIN products p ON td.product_id = p.id WHERE td.transaction_id = $tid");
                    while ($d = mysqli_fetch_assoc($detail)): ?>
                        <li><?= htmlspecialchars($d['nama_produk']) ?> (<?= $d['jumlah'] ?> x <?= rupiah($d['harga_satuan']) ?>) = <strong><?= rupiah($d['subtotal']) ?></strong></li>
                    <?php endwhile; ?>
                </ul>
                <div class="text-end fw-bold price">Total Bayar: <?= rupiah($t['total_harga']) ?></div>
            </div>
        </div>
    <?php endwhile; ?>
</main><footer class="py-4 mt-4"><div class="container small">Peukan Tech · Your order, tracked with clarity.</div></footer>
</body>
</html>

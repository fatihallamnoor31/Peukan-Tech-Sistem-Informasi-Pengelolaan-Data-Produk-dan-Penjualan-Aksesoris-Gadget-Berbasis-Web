<?php
require '../koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pembeli') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Tambah Item ke Keranjang
if (isset($_GET['aksi']) && $_GET['aksi'] === 'tambah' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $_SESSION['keranjang'][$id] = ($_SESSION['keranjang'][$id] ?? 0) + 1;
    header("Location: keranjang.php");
    exit;
}

// Hapus Item dari Keranjang
if (isset($_GET['aksi']) && $_GET['aksi'] === 'hapus' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    unset($_SESSION['keranjang'][$id]);
    header("Location: keranjang.php");
    exit;
}

// Proses Checkout
if (isset($_POST['checkout']) && !empty($_SESSION['keranjang'])) {
    $pembeli_id = (int)$_SESSION['user_id'];
    $total_bayar = 0;
    $items_valid = [];

    // Validasi stok semua produk di keranjang
    foreach ($_SESSION['keranjang'] as $prod_id => $qty) {
        $q = mysqli_query($conn, "SELECT * FROM products WHERE id = $prod_id");
        if ($p = mysqli_fetch_assoc($q)) {
            if ($p['stok'] < $qty) {
                $error = "Stok produk '{$p['nama_produk']}' tidak mencukupi (tersisa {$p['stok']}).";
                break;
            }
            $subtotal = $p['harga'] * $qty;
            $total_bayar += $subtotal;
            $items_valid[] = [
                'id'       => $prod_id,
                'qty'      => $qty,
                'harga'    => $p['harga'],
                'subtotal' => $subtotal
            ];
        }
    }

    if (!isset($error) && !empty($items_valid)) {
        $kode_trx = "TRX-" . date("YmdHis") . rand(10, 99);
        mysqli_query($conn, "INSERT INTO transactions (kode_transaksi, pembeli_id, total_harga) VALUES ('$kode_trx', $pembeli_id, $total_bayar)");
        $trx_id = mysqli_insert_id($conn);

        foreach ($items_valid as $item) {
            mysqli_query($conn, "INSERT INTO transaction_details (transaction_id, product_id, jumlah, harga_satuan, subtotal) 
                                 VALUES ($trx_id, {$item['id']}, {$item['qty']}, {$item['harga']}, {$item['subtotal']})");
            mysqli_query($conn, "UPDATE products SET stok = stok - {$item['qty']} WHERE id = {$item['id']}");
        }

        unset($_SESSION['keranjang']);
        echo "<script>alert('Checkout berhasil! Kode Transaksi: $kode_trx'); window.location='riwayat.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Peukan Tech — Keranjang</title><link rel="icon" href="../assets/logo.png"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/peukan.css"></head>
<body><nav class="navbar navbar-tech navbar-dark py-3"><div class="container"><a class="navbar-brand d-flex align-items-center gap-2" href="../index.php"><img src="../assets/logo.png" class="brand-logo" alt="Peukan Tech"><span>Peukan Tech <small class="text-white-50">/ Keranjang</small></span></a>
        <div>
            <a href="../index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Lanjut Belanja</a><a href="riwayat.php" class="btn btn-cyan btn-sm"><i class="bi bi-receipt me-1"></i>Riwayat</a>
        </div>
    </div>
</nav>

<main class="container py-4"><div class="mb-4"><div class="eyebrow">Your selection</div><h1>Keranjang Belanja</h1><p class="text-muted">Review item pilihanmu sebelum checkout.</p></div>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="row g-4"><div class="col-lg-8"><div class="card table-card"><div class="card-body table-responsive">
            <?php if (empty($_SESSION['keranjang'])): ?>
                <p class="mb-0">Keranjang belanja masih kosong. <a href="../index.php">Pilih produk di sini</a>.</p>
            <?php else: ?>
                <table class="table align-middle">
                    <tr><th>Produk</th><th>Harga Satuan</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr>
                    <?php 
                    $grand_total = 0;
                    foreach ($_SESSION['keranjang'] as $id => $qty): 
                        $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
                        if ($prod = mysqli_fetch_assoc($res)):
                            $sub = $prod['harga'] * $qty;
                            $grand_total += $sub;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($prod['nama_produk']) ?></td>
                        <td><?= rupiah($prod['harga']) ?></td>
                        <td><?= $qty ?></td>
                        <td><?= rupiah($sub) ?></td>
                        <td><a href="?aksi=hapus&id=<?= $id ?>" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></a></td>
                    </tr>
                    <?php endif; endforeach; ?>
                    <tr>
                        <th colspan="3" class="text-end">Total Pembayaran</th><th colspan="2" class="price"><?= rupiah($grand_total) ?></th>
                    </tr>
                </table></div></div></div><div class="col-lg-4"><div class="card table-card sticky-lg-top" style="top:20px"><div class="card-body p-4"><h4 class="section-title">Ringkasan Belanja</h4><div class="d-flex justify-content-between mt-4 mb-3"><span class="text-muted">Total bayar</span><strong class="price"><?= rupiah($grand_total ?? 0) ?></strong></div><form method="POST"><button type="submit" name="checkout" class="btn btn-violet w-100"><i class="bi bi-shield-check me-1"></i>Checkout Sekarang</button></form><small class="text-muted d-block mt-3"><i class="bi bi-lock me-1"></i>Stok akan divalidasi saat checkout.</small></div></div></div></div>
            <?php endif; ?>
        </div>
    </div></main><footer class="py-4 mt-4"><div class="container small">Peukan Tech · Belanja gear favoritmu dengan nyaman.</div></footer>
</body>
</html>

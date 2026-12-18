<?php
require '../koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjual') {
    header("Location: ../login.php");
    exit;
}

$penjual_id = (int)$_SESSION['user_id'];
$id_produk  = (int)($_GET['id'] ?? 0);

$data = mysqli_query($conn, "SELECT * FROM products WHERE id = $id_produk AND user_id = $penjual_id");
if (mysqli_num_rows($data) === 0) {
    header("Location: index.php");
    exit;
}
$produk = mysqli_fetch_assoc($data);

if (isset($_POST['update_produk'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $category_id = (int)$_POST['category_id'];
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $gambar_lama = $produk['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_file  = $_FILES['gambar']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $nama_baru = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $nama_file);

        if (in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'])) {
            move_uploaded_file($tmp_file, '../assets/uploads/' . $nama_baru);
            @unlink('../assets/uploads/' . $gambar_lama);
            $gambar_lama = $nama_baru;
        }
    }

    $q = "UPDATE products SET category_id=$category_id, nama_produk='$nama_produk', harga=$harga, 
          stok=$stok, deskripsi='$deskripsi', gambar='$gambar_lama' 
          WHERE id=$id_produk AND user_id=$penjual_id";
    mysqli_query($conn, $q);
    header("Location: index.php");
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Peukan Tech — Edit Produk</title><link rel="icon" href="../assets/logo.png"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/peukan.css"></head>
<body class="auth-shell py-4"><div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="auth-card"><div class="p-4 p-lg-5"><div class="d-flex align-items-center gap-2 mb-4"><img src="../assets/logo.png" class="brand-logo" alt="Peukan Tech"><div><div class="eyebrow">Seller workspace</div><h3 class="mb-0">Edit Produk</h3></div></div>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-2">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label>Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                                    <option value="<?= $k['id'] ?>" <?= ($produk['category_id'] == $k['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($k['nama_kategori']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col">
                                <label>Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" value="<?= $produk['harga'] ?>" required>
                            </div>
                            <div class="col">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control" value="<?= $produk['stok'] ?>" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Ganti Foto Produk (Opsional)</label><br>
                            <div class="preview-box mb-2"><img src="../assets/uploads/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>"></div><input type="file" name="gambar" id="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="update_produk" class="btn btn-violet"><i class="bi bi-check2-circle me-1"></i>Simpan Perubahan</button>
                            <a href="index.php" class="btn btn-light border">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<script>document.getElementById('gambar')?.addEventListener('change',function(e){const f=e.target.files[0];if(f){document.querySelector('.preview-box img').src=URL.createObjectURL(f);}});</script></div></div>
</div>
</body>
</html>

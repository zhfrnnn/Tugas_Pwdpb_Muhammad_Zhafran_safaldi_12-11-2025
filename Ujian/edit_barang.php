<?php
session_start();
include 'koneksi.php';


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_GET['kode_barang']) || empty($_GET['kode_barang'])) {
    $_SESSION['msg'] = ['type' => 'warning', 'text' => 'Kode barang tidak diberikan.'];
    header('Location: view_barang.php');
    exit;
}

$kode = $_GET['kode_barang'];


$stmt = mysqli_prepare($koneksi, "SELECT kode_barang, nama_barang, jml_barang, deskripsi_barang FROM barang WHERE kode_barang = ?");
if (!$stmt) {
    $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Gagal menyiapkan query: ' . mysqli_error($koneksi)];
    header('Location: view_barang.php');
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $kode);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$item) {
    $_SESSION['msg'] = ['type' => 'info', 'text' => 'Barang tidak ditemukan.'];
    header('Location: view_barang.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-light bg-white border-bottom">
      <div class="container">
        <a class="navbar-brand" href="view_barang.php">&larr; Kembali ke Daftar</a>
      </div>
    </nav>

    <div class="container" style="max-width:640px;">
        <div class="card mt-4">
            <div class="card-header">Edit Barang (Kode: <?= htmlspecialchars($item['kode_barang']) ?>)</div>
            <div class="card-body">
                <form method="post" action="proses_edit.php">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="kode_barang" value="<?= htmlspecialchars($item['kode_barang']) ?>">

                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input class="form-control" type="text" value="<?= htmlspecialchars($item['kode_barang']) ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input class="form-control" type="text" name="nama_barang" value="<?= htmlspecialchars($item['nama_barang']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Barang</label>
                        <input class="form-control" type="number" name="jml_barang" value="<?= htmlspecialchars($item['jml_barang']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Barang</label>
                        <textarea class="form-control" name="deskripsi_barang" rows="3"><?= htmlspecialchars($item['deskripsi_barang']) ?></textarea>
                    </div>

                    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                    <a class="btn btn-secondary ms-2" href="view_barang.php">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

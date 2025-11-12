<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background:#f8f9fa; }</style>
</head>
<body>
    <nav class="navbar navbar-light bg-white border-bottom">
      <div class="container">
        <a class="navbar-brand" href="view_barang.php">&larr; Kembali ke Daftar</a>
      </div>
    </nav>

    <div class="container" style="max-width:640px;">
        <div class="card mt-4">
            <div class="card-header">Input Data Barang</div>
            <div class="card-body">
                <form method="post" action="proses_simpan.php">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input class="form-control" type="text" name="kode_barang" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input class="form-control" type="text" name="nama_barang" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Barang</label>
                        <input class="form-control" type="number" name="jml_barang" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Barang</label>
                        <textarea class="form-control" name="deskripsi_barang" rows="3"></textarea>
                    </div>

                    <button class="btn btn-success" type="submit">Simpan</button>
                    <a class="btn btn-secondary ms-2" href="view_barang.php">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

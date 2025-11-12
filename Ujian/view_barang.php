<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include "koneksi.php";

$result = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");


$flash = null;
if (isset($_SESSION['msg'])) {
    $flash = $_SESSION['msg'];
    unset($_SESSION['msg']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Barang</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .table-wrap { max-width: 1000px; margin: 30px auto; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
      <div class="container">
        <a class="navbar-brand" href="#">Gudang</a>
        <div class="ms-auto">
          <a class="btn btn-primary btn-sm" href="tambah_barang.php">+ Tambah Barang</a>
        </div>
      </div>
    </nav>

    <div class="container table-wrap">
        <h2 class="mt-4 mb-3">Daftar Barang</h2>

        <?php if ($flash): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash['text']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="mb-3 d-flex justify-content-between">
            <div>
                <input id="searchBox" class="form-control form-control-sm" style="width:260px;" placeholder="Cari nama atau kode...">
            </div>
        </div>

        <div class="table-responsive">
            <table id="barangTable" class="table table-striped table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td class="text-center"><?= htmlspecialchars($row['kode_barang']) ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td class="text-center"><?= htmlspecialchars($row['jml_barang']) ?></td>
                        <td><?= htmlspecialchars($row['deskripsi_barang']) ?></td>
                        <td class="text-center">
                            
                            <a href="edit_barang.php?kode_barang=<?= urlencode($row['kode_barang']) ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>

                            <form method="post" action="hapus_barang.php" class="d-inline delete-form">
                                <input type="hidden" name="kode_barang" value="<?= htmlspecialchars($row['kode_barang']) ?>">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // search filter
        document.getElementById('searchBox').addEventListener('input', function(e){
            const q = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#barangTable tbody tr');
            rows.forEach(r => {
                const text = r.textContent.toLowerCase();
                r.style.display = text.indexOf(q) > -1 ? '' : 'none';
            });
        });

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(ev){
                const name = this.closest('tr').querySelector('td:nth-child(2)').textContent.trim();
                if (!confirm('Yakin ingin menghapus "' + name + '" ?')) {
                    ev.preventDefault();
                }
            });
        });
    </script>
</body>
</html>

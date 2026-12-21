<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM kuliner_salatiga ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kuliner — Peta Rasa Salatiga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md navbar-dark navbar-hijau sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shop"></i> Peta Rasa Salatiga
        </a>
        <div class="navbar-nav flex-row gap-2 ms-auto">
            <a class="nav-link px-2" href="index.php">Beranda</a>
            <a class="nav-link px-2" href="peta.php">Peta Interaktif</a>
            <a class="nav-link active px-2" href="tabel.php">Data Kuliner</a>
        </div>
    </div>
</nav>

<main class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 fw-bold text-utama mb-0">Data Kuliner Kota Salatiga</h1>
            <small class="text-muted">Daftar destinasi kuliner legendaris Kota Salatiga</small>
        </div>
        <button class="btn btn-utama btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Data
        </button>
    </div>

    <div class="kartu-hijau rounded table-responsive">
        <table class="table table-hover tabel-hijau align-middle mb-0 small">
            <thead>
                <tr>
                    <th>No</th><th>Nama Kuliner</th><th>Kategori</th><th>Menu Andalan</th>
                    <th>Kecamatan</th><th>Alamat</th><th>Jam Buka</th><th>Latitude</th><th>Longitude</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                    $dot = 'dot-minuman';
                    if (stripos($row['kategori'], 'Makanan') !== false) $dot = 'dot-makanan';
                    elseif (stripos($row['kategori'], 'Camilan') !== false) $dot = 'dot-camilan';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_kuliner']) ?></td>
                        <td class="text-nowrap"><span class="dot <?= $dot ?>"></span><?= htmlspecialchars($row['kategori']) ?></td>
                        <td><?= htmlspecialchars($row['menu_andalan']) ?></td>
                        <td><?= htmlspecialchars($row['kecamatan']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td class="text-nowrap"><?= htmlspecialchars($row['jam_buka'] ?? '-') ?></td>
                        <td class="text-nowrap"><?= $row['latitude'] ?? '-' ?></td>
                        <td class="text-nowrap"><?= $row['longitude'] ?? '-' ?></td>
                        <td class="text-nowrap">
                            <button type="button" class="btn btn-outline-success btn-sm" title="Edit"
                                data-bs-toggle="modal" data-bs-target="#modalEdit"
                                data-id="<?= $row['id'] ?>"
                                data-nama="<?= htmlspecialchars($row['nama_kuliner'], ENT_QUOTES) ?>"
                                data-kategori="<?= htmlspecialchars($row['kategori'], ENT_QUOTES) ?>"
                                data-menu="<?= htmlspecialchars($row['menu_andalan'], ENT_QUOTES) ?>"
                                data-kecamatan="<?= htmlspecialchars($row['kecamatan'], ENT_QUOTES) ?>"
                                data-alamat="<?= htmlspecialchars($row['alamat'], ENT_QUOTES) ?>"
                                data-jam="<?= htmlspecialchars($row['jam_buka'] ?? '', ENT_QUOTES) ?>"
                                data-lat="<?= $row['latitude'] ?? '' ?>"
                                data-lng="<?= $row['longitude'] ?? '' ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm" title="Hapus"
                                onclick="return confirm('Hapus data ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- Modal Tambah Data -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form action="tambah.php" method="POST" class="modal-content kartu-hijau overflow-hidden">
            <div class="modal-header hero-hijau">
                <h5 class="modal-title fs-6 fw-bold">Tambah Lokasi Kuliner</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small mb-1">Nama Kuliner</label>
                    <input type="text" name="nama_kuliner" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small mb-1">Kategori</label>
                        <select name="kategori" class="form-select form-select-sm">
                            <option>Makanan Berat</option>
                            <option>Camilan &amp; Oleh-oleh</option>
                            <option>Kedai &amp; Minuman</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-1">Kecamatan</label>
                        <select name="kecamatan" class="form-select form-select-sm">
                            <option>Argomulyo</option><option>Sidomukti</option>
                            <option>Sidorejo</option><option>Tingkir</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Menu Andalan</label>
                    <input type="text" name="menu_andalan" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Alamat</label>
                    <textarea name="alamat" class="form-control form-control-sm" rows="2" required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Jam Buka</label>
                    <input type="text" name="jam_buka" class="form-control form-control-sm" placeholder="Contoh: Setiap hari, 08.00-17.00">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small mb-1">Latitude</label>
                        <input type="number" step="any" name="latitude" class="form-control form-control-sm" placeholder="-7.3305">
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-1">Longitude</label>
                        <input type="number" step="any" name="longitude" class="form-control form-control-sm" placeholder="110.5084">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-success-subtle">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-utama btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form action="edit.php" method="POST" class="modal-content kartu-hijau overflow-hidden">
            <input type="hidden" name="id" id="edit-id">
            <div class="modal-header hero-hijau">
                <h5 class="modal-title fs-6 fw-bold">Edit Lokasi Kuliner</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small mb-1">Nama Kuliner</label>
                    <input type="text" name="nama_kuliner" id="edit-nama" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small mb-1">Kategori</label>
                        <select name="kategori" id="edit-kategori" class="form-select form-select-sm">
                            <option value="Makanan Berat">Makanan Berat</option>
                            <option value="Camilan &amp; Oleh-oleh">Camilan &amp; Oleh-oleh</option>
                            <option value="Kedai &amp; Minuman">Kedai &amp; Minuman</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-1">Kecamatan</label>
                        <select name="kecamatan" id="edit-kecamatan" class="form-select form-select-sm">
                            <option value="Argomulyo">Argomulyo</option>
                            <option value="Sidomukti">Sidomukti</option>
                            <option value="Sidorejo">Sidorejo</option>
                            <option value="Tingkir">Tingkir</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Menu Andalan</label>
                    <input type="text" name="menu_andalan" id="edit-menu" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Alamat</label>
                    <textarea name="alamat" id="edit-alamat" class="form-control form-control-sm" rows="2" required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Jam Buka</label>
                    <input type="text" name="jam_buka" id="edit-jam" class="form-control form-control-sm" placeholder="Contoh: Setiap hari, 08.00-17.00">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small mb-1">Latitude</label>
                        <input type="number" step="any" name="latitude" id="edit-lat" class="form-control form-control-sm" placeholder="-7.3305">
                    </div>
                    <div class="col-6">
                        <label class="form-label small mb-1">Longitude</label>
                        <input type="number" step="any" name="longitude" id="edit-lng" class="form-control form-control-sm" placeholder="110.5084">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-success-subtle">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-utama btn-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<footer class="footer-hijau py-3 mt-auto text-center small">
    Peta Rasa Salatiga &middot; Peta Kuliner Legendaris Kota Salatiga
</footer>

<script>
    var modalEdit = document.getElementById('modalEdit');
    modalEdit.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        document.getElementById('edit-id').value        = btn.dataset.id;
        document.getElementById('edit-nama').value      = btn.dataset.nama;
        document.getElementById('edit-kategori').value  = btn.dataset.kategori;
        document.getElementById('edit-menu').value      = btn.dataset.menu;
        document.getElementById('edit-kecamatan').value = btn.dataset.kecamatan;
        document.getElementById('edit-alamat').value    = btn.dataset.alamat;
        document.getElementById('edit-jam').value       = btn.dataset.jam;
        document.getElementById('edit-lat').value       = btn.dataset.lat;
        document.getElementById('edit-lng').value       = btn.dataset.lng;
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
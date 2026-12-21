<?php
include 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM kuliner_salatiga");
$data = [];
$jml_makanan = 0; $jml_camilan = 0; $jml_minuman = 0;

// Siapkan penghitung per kecamatan
$per_kecamatan = [
    'Sidorejo'  => 0,
    'Tingkir'   => 0,
    'Argomulyo' => 0,
    'Sidomukti' => 0
];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;

    if (stripos($row['kategori'], 'Makanan') !== false) $jml_makanan++;
    elseif (stripos($row['kategori'], 'Camilan') !== false) $jml_camilan++;
    else $jml_minuman++;

    $kec = trim($row['kecamatan']);
    if (isset($per_kecamatan[$kec])) {
        $per_kecamatan[$kec]++;
    }
}
arsort($per_kecamatan); // urutkan dari jumlah lokasi terbanyak
$total = count($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Rasa Salatiga — Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="style.css?v=4">
</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark navbar-hijau sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shop"></i> Peta Rasa Salatiga
        </a>
        <div class="navbar-nav flex-row gap-2 ms-auto">
            <a class="nav-link active px-2" href="index.php">Beranda</a>
            <a class="nav-link px-2" href="peta.php">Peta Interaktif</a>
            <a class="nav-link px-2" href="tabel.php">Data Kuliner</a>
        </div>
    </div>
</nav>

<section class="hero-hijau py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-5">
                <p class="small fw-semibold text-uppercase hero-sub mb-2">Kota Salatiga &middot; Jawa Tengah</p>
                <h1 class="fw-bold mb-3">Wisata Kuliner Kota Salatiga</h1>
                <p class="hero-sub mb-4">Sebaran destinasi kuliner legendaris Kota Salatiga lengkap dengan menu andalan, jam buka, dan lokasinya.</p>
                <a href="peta.php" class="btn btn-hero me-2"><i class="bi bi-map"></i> Buka Peta</a>
                <a href="tabel.php" class="btn btn-outline-light"><i class="bi bi-table"></i> Lihat Data</a>
            </div>
            <div class="col-md-7">
                <div id="miniMap" class="rounded" style="height: 300px; border: 2px solid rgba(255,255,255,0.3);"></div>
            </div>
        </div>
    </div>
</section>

<main class="container my-4">
    <!-- 4 Kartu Statistik Kategori -->
    <div class="row g-3 text-center">
        <div class="col-6 col-md-3"><div class="kartu-hijau rounded p-3"><h2 class="fw-bold mb-0"><?= $total ?></h2><small class="text-muted">Total Lokasi</small></div></div>
        <div class="col-6 col-md-3"><div class="kartu-hijau rounded p-3"><h2 class="fw-bold mb-0"><?= $jml_makanan ?></h2><small class="text-muted">Makanan Berat</small></div></div>
        <div class="col-6 col-md-3"><div class="kartu-hijau rounded p-3"><h2 class="fw-bold mb-0"><?= $jml_camilan ?></h2><small class="text-muted">Camilan &amp; Oleh-oleh</small></div></div>
        <div class="col-6 col-md-3"><div class="kartu-hijau rounded p-3"><h2 class="fw-bold mb-0"><?= $jml_minuman ?></h2><small class="text-muted">Kedai &amp; Minuman</small></div></div>
    </div>

    <!-- Sebaran per Kecamatan -->
    <div class="kartu-hijau rounded p-3 p-md-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0">Sebaran per Kecamatan</h2>
            <small class="text-muted"><?= $total ?> lokasi terdata</small>
        </div>
        <div class="row g-3">
            <?php foreach ($per_kecamatan as $nama_kec => $jumlah): ?>
                <?php $persen = ($total > 0) ? round(($jumlah / $total) * 100) : 0; ?>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-medium"><?= $nama_kec ?></span>
                        <span class="text-muted"><?= $jumlah ?> lokasi (<?= $persen ?>%)</span>
                    </div>
                    <div class="progress" style="height: 8px; background-color: #dce8de;">
                        <div class="progress-bar" style="width: <?= $persen ?>%; background-color: #2d5a3c;"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Baris Tipis Sumber Data -->
    <div class="border-top border-success-subtle mt-4 pt-3 small text-muted d-flex flex-column flex-md-row justify-content-between gap-1">
        <div>
            <strong class="text-dark">Sumber data:</strong>
            Kuliner Heritage Disbudpar Kota Salatiga
            (<a href="https://tourism.salatiga.go.id" target="_blank" class="text-muted">tourism.salatiga.go.id</a>)
            &middot; Peta dasar OpenStreetMap &amp; GeoServer WMS
        </div>
        <div>Putra Immanuel Eka Prabowo &middot; 25/568122/SV/27368</div>
    </div>
</main>

<footer class="footer-hijau py-3 mt-4 text-center small">
    Peta Rasa Salatiga &middot; Peta Kuliner Legendaris Kota Salatiga
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var data = <?= json_encode($data) ?>;
    var map = L.map('miniMap').setView([-7.3305, 110.5084], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Pane khusus agar WMS selalu di bawah titik kuliner (overlayPane = 400)
    map.createPane('paneBatas');
    map.getPane('paneBatas').style.zIndex = 310;

    map.createPane('paneJalan');
    map.getPane('paneJalan').style.zIndex = 320;

    // Layer GeoServer WMS
    var urlWms = 'http://localhost:8080/geoserver/res_pgweb/wms';
    var batas = L.tileLayer.wms(urlWms, {
        layers: 'res_pgweb:Kecamatan_Salatiga',
        format: 'image/png',
        transparent: true,
        opacity: 0.75,
        pane: 'paneBatas'
    }).addTo(map);

    var jalan = L.tileLayer.wms(urlWms, {
        layers: 'res_pgweb:Jalan',
        format: 'image/png',
        transparent: true,
        opacity: 0.8,
        pane: 'paneJalan'
    }).addTo(map);

    var titik = [];
    for (var i = 0; i < data.length; i++) {
        var d = data[i];
        var lat = parseFloat(d.latitude);
        var lng = parseFloat(d.longitude);
        if (isNaN(lat) || isNaN(lng)) continue;

        var warna = '#b7791f';
        if (d.kategori.includes('Makanan')) warna = '#1d4e6f';
        else if (d.kategori.includes('Camilan')) warna = '#2f857e';

        L.circleMarker([lat, lng], {
            radius: 7, fillColor: warna, color: '#fff', weight: 2, fillOpacity: 0.9
        }).bindTooltip(d.nama_kuliner, {
            direction: 'top',
            offset: [0, -7]
        }).bindPopup('<b>' + d.nama_kuliner + '</b><br>' + d.kategori).addTo(map);

        titik.push([lat, lng]);
    }

    // Zoom otomatis menyesuaikan sebaran titik kuliner
    if (titik.length > 0) {
        map.fitBounds(titik, { padding: [25, 25], maxZoom: 14 });
    }
</script>
</body>
</html>
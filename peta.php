<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM kuliner_salatiga WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Interaktif — Peta Rasa Salatiga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark navbar-hijau sticky-top">
    <div class="container-fluid px-3">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shop"></i> Peta Rasa Salatiga
        </a>
        <div class="navbar-nav flex-row gap-3 ms-auto">
            <a class="nav-link" href="index.php">Beranda</a>
            <a class="nav-link active" href="peta.php">Peta Interaktif</a>
            <a class="nav-link" href="tabel.php">Data Kuliner</a>
        </div>
    </div>
</nav>

<div class="position-relative">
    <div id="map" class="peta-full"></div>

    <!-- Kotak legenda: Titik Kuliner + Legenda WMS GeoServer -->
    <div class="position-absolute bottom-0 end-0 mb-4 me-2 bg-white border rounded p-2 small" style="z-index: 1000; max-height: 280px; overflow-y: auto;">
        <div class="fw-semibold mb-1">Lokasi Kuliner</div>
        <div><span class="dot dot-makanan"></span>Makanan Berat</div>
        <div><span class="dot dot-camilan"></span>Camilan &amp; Oleh-oleh</div>
        <div><span class="dot dot-minuman"></span>Kedai &amp; Minuman</div>

        <hr class="my-2">
        <div class="fw-semibold mb-1">Jaringan Jalan</div>
        <img src="http://localhost:8080/geoserver/res_pgweb/wms?REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=res_pgweb:Jalan" alt="Legenda Jalan">

        <hr class="my-2">
        <div class="fw-semibold mb-1">Batas Kecamatan</div>
        <img src="http://localhost:8080/geoserver/res_pgweb/wms?REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=res_pgweb:Kecamatan_Salatiga" alt="Legenda Kecamatan">
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var data = <?= json_encode($data) ?>;
    var map = L.map('map').setView([-7.3305, 110.5084], 13);

    // Basemap
    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
    var satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '&copy; Esri'
    });

    // Layer GeoServer WMS (urutan: batas di bawah, jalan di atasnya)
    map.createPane('paneBatas');
    map.getPane('paneBatas').style.zIndex = 310;

    map.createPane('paneJalan');
    map.getPane('paneJalan').style.zIndex = 320;

    var urlWms = 'http://localhost:8080/geoserver/res_pgweb/wms';
    var batas = L.tileLayer.wms(urlWms, {
        layers: 'res_pgweb:Kecamatan_Salatiga',

        format: 'image/png',
        transparent: true,
        pane: 'paneBatas'
    }).addTo(map);

    var jalan = L.tileLayer.wms(urlWms, {
        layers: 'res_pgweb:Jalan',
        format: 'image/png',
        transparent: true,
        pane: 'paneJalan'
    }).addTo(map);

    // Titik kuliner dari MySQL
    var layerKuliner = L.layerGroup().addTo(map);
    for (var i = 0; i < data.length; i++) {
        var d = data[i];
        var lat = parseFloat(d.latitude);
        var lng = parseFloat(d.longitude);
        if (isNaN(lat) || isNaN(lng)) continue;

        var warna = '#b7791f';
        if (d.kategori.includes('Makanan')) warna = '#1d4e6f';
        else if (d.kategori.includes('Camilan')) warna = '#2f857e';

        L.circleMarker([lat, lng], {
            radius: 8, fillColor: warna, color: '#fff', weight: 2, fillOpacity: 0.9
        }).bindTooltip(d.nama_kuliner, {
            direction: 'top',
            offset: [0, -8]
        }).bindPopup(
            '<b>' + d.nama_kuliner + '</b><br>' + d.kategori +
            '<br><b>Menu:</b> ' + d.menu_andalan +
            '<br><b>Jam Buka:</b> ' + d.jam_buka +
            '<br><b>Alamat:</b> ' + d.alamat
        ).addTo(layerKuliner);
    }

    // Kontrol layer & skala
    L.control.layers(
        { 'OpenStreetMap': osm, 'Citra Satelit': satelit },
        { 'Lokasi Kuliner': layerKuliner, 'Jaringan Jalan': jalan, 'Batas Kecamatan': batas }
    ).addTo(map);
    L.control.scale({ imperial: false }).addTo(map);
</script>
</body>
</html>
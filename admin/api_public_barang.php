<?php
header('Content-Type: application/json');

$urlBarang = "https://ustiventory.dwirr.com/api/barang/";
$barang = json_decode(file_get_contents($urlBarang), true)['results'] ?? [];

$pengajuan = json_decode(
    file_get_contents("http://localhost/ustiventory/public/api_pengajuan_disetujui.php"),
    true
)['results'] ?? [];

// hitung dipinjam
$dipinjam = [];
foreach ($pengajuan as $p) {
    if ($p['status_pengajuan'] !== 'disetujui') continue;
    foreach ($p['barang_diajukan'] ?? [] as $b) {
        $kode = $b['barang'];
        $dipinjam[$kode] = ($dipinjam[$kode] ?? 0) + (int)$b['jumlah_pinjam'];
    }
}

// gabungkan
foreach ($barang as &$b) {
    $kode = $b['kode'];
    $b['dipinjam'] = $dipinjam[$kode] ?? 0;
    $b['sisa'] = max(0, $b['jumlah'] - $b['dipinjam']);
}

echo json_encode($barang);

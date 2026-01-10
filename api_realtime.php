<?php
/* =========================
   API REALTIME UPDATE
   UNTUK MENGHINDARI CORS
========================= */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

/* =========================
   AMBIL PARAMETER
========================= */
$page     = max(1, (int)($_GET['page'] ?? 1));
$search   = $_GET['search'] ?? '';
$kategori = $_GET['kategori'] ?? '';

/* =========================
   URL API BARANG
========================= */
$query = http_build_query(array_filter([
    'page'     => $page,
    'search'   => $search,
    'kategori' => $kategori
]));

$url = "https://ustiventory.dwirr.com/api/barang/?$query";

/* =========================
   AMBIL BARANG
========================= */
$barang = [];
$response = @file_get_contents($url);

if ($response !== false) {
    $data = json_decode($response, true);
    $barang = $data['results'] ?? [];
}

/* =========================
   AMBIL DATA PENGAJUAN DISETUJUI (LOCAL)
========================= */
$dipinjam = [];
$json = @file_get_contents("http://localhost/ustiventory/public/api_pengajuan_disetujui.php");

/* fallback pakai curl jika perlu */
if ($json === false) {
    $ch = curl_init("http://localhost/ustiventory/public/api_pengajuan_disetujui.php");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5
    ]);
    $json = curl_exec($ch);
    curl_close($ch);
}

$pengajuan = json_decode($json, true);

/* pastikan list aman */
$list = [];

/* format {results:[...]} */
if (isset($pengajuan['results']) && is_array($pengajuan['results'])) {
    $list = $pengajuan['results'];
}
/* format langsung array */
elseif (is_array($pengajuan)) {
    $list = $pengajuan;
}

/* =========================
   HITUNG JUMLAH DIPINJAM
========================= */
foreach ($list as $p) {
    if (($p['status_pengajuan'] ?? '') !== 'disetujui') continue;

    if (!empty($p['barang_diajukan']) && is_array($p['barang_diajukan'])) {
        foreach ($p['barang_diajukan'] as $b) {
            $kode = $b['barang'] ?? null;
            $qty  = (int)($b['jumlah_pinjam'] ?? 0);

            if ($kode) {
                $dipinjam[$kode] = ($dipinjam[$kode] ?? 0) + $qty;
            }
        }
    }
}

/* =========================
   FORMAT DATA UNTUK CLIENT
========================= */
$output = [];

foreach ($barang as $b) {
    $kode    = $b['kode'];
    $jumlah  = (int)$b['jumlah'];
    $dipakai = $dipinjam[$kode] ?? 0;
    $sisa    = max(0, $jumlah - $dipakai);
    
    // Determine stock status
    $stock_class = 'stock-available';
    $stock_text = 'Tersedia';
    if ($sisa == 0) {
        $stock_class = 'stock-out';
        $stock_text = 'Stok Habis';
    } elseif ($sisa <= 3) {
        $stock_class = 'stock-low';
        $stock_text = 'Stok Terbatas';
    }
    
    $output[] = [
        'kode' => $kode,
        'nama' => $b['nama'] ?? '',
        'jumlah' => $jumlah,
        'dipakai' => $dipakai,
        'sisa' => $sisa,
        'stock_class' => $stock_class,
        'stock_text' => $stock_text,
        'kategori' => $b['kategori'] ?? 'Umum'
    ];
}

echo json_encode([
    'success' => true,
    'total' => count($output),
    'data' => $output,
    'timestamp' => date('Y-m-d H:i:s')
]);
?>
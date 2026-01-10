<?php
session_start();

/* =========================
   CEK LOGIN
========================= */
if (!isset($_SESSION['token'])) {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['kode'])) {
    echo "Kode barang tidak ada";
    exit;
}

$token = $_SESSION['token'];
$kode = $_GET['kode'];

/* =========================
   REQUEST KE API
========================= */
$url = "https://ustiventory.dwirr.com/api/barang/" . urlencode($kode) . "/";

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code != 200) {
    echo "Barang tidak ditemukan";
    exit;
}

$barang = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Barang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container py-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-blue-700">📦 Detail Barang</h2>
        <p class="text-gray-600">Informasi lengkap barang inventaris</p>
    </div>

    <!-- CARD DETAIL -->
    <div class="bg-white rounded shadow-sm p-4 row">

        <!-- GAMBAR -->
        <div class="col-md-4 text-center">
            <?php if (!empty($barang['gambar'])): ?>
                <img src="<?= htmlspecialchars($barang['gambar']) ?>"
                     class="img-fluid rounded shadow mb-3"
                     alt="Gambar Barang">
            <?php else: ?>
                <div class="border rounded p-4 text-gray-500">
                    Tidak ada gambar
                </div>
            <?php endif; ?>
        </div>

        <!-- DETAIL -->
        <div class="col-md-8">
            <table class="table table-borderless">
                <tr>
                    <th class="w-25 text-gray-600">Kode</th>
                    <td class="font-semibold"><?= htmlspecialchars($barang['kode']) ?></td>
                </tr>
                <tr>
                    <th class="text-gray-600">Nama</th>
                    <td><?= htmlspecialchars($barang['nama']) ?></td>
                </tr>
                <tr>
                    <th class="text-gray-600">Kategori</th>
                    <td><?= htmlspecialchars($barang['kategori']) ?></td>
                </tr>
                <tr>
                    <th class="text-gray-600">Jumlah</th>
                    <td><?= htmlspecialchars($barang['jumlah']) ?></td>
                </tr>
                <tr>
                    <th class="text-gray-600 align-top">Deskripsi</th>
                    <td><?= nl2br(htmlspecialchars($barang['deskripsi'])) ?></td>
                </tr>
            </table>

            <!-- AKSI -->
            <div class="mt-4 d-flex gap-2">
                <a href="barang.php" class="btn btn-secondary">
                    ⬅ Kembali
                </a>
                <a href="barang_edit.php?kode=<?= urlencode($barang['kode']) ?>"
                   class="btn btn-warning">
                    ✏️ Edit
                </a>
            </div>
        </div>

    </div>

</div>

</body>
</html>


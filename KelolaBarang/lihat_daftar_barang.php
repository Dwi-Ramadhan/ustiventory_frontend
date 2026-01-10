<?php
$api_url = "https://ustiventory.dwirr.com/api/barang/?format=json";

$params = array_filter([
    'kategori'  => $_GET['kategori'] ?? null,
    'search'    => $_GET['search'] ?? null,
    'page'      => $_GET['page'] ?? 1,
    'page_size' => $_GET['page_size'] ?? 10,
]);

$query = http_build_query($params);

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $api_url . '&' . $query,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Accept: application/json'
    ],
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
]);

$response = curl_exec($ch);

if ($response === false) {
    die("cURL Error: " . curl_error($ch));
}

curl_close($ch);

$data = json_decode($response, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo "<pre>";
    echo htmlspecialchars($response);
    exit("❌ Response bukan JSON");
}

$items = $data['results'] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Barang</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; }
        .container { width: 90%; margin: 30px auto; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ddd; }
        th { background: #2563eb; color: #fff; }
        form { margin-bottom: 15px; }
        input, button { padding: 8px; }
        button { cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h2>📦 Kelola Barang</h2>

    <!-- FORM FILTER -->
    <form method="GET">
        <input type="text" name="search" placeholder="Cari nama / kode"
               value="<?= htmlspecialchars($search) ?>">
        <input type="text" name="kategori" placeholder="Kategori"
               value="<?= htmlspecialchars($kategori) ?>">
        <button type="submit">Cari</button>
    </form>

    <!-- TABEL DATA -->
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($items)): ?>
            <tr>
                <td colspan="6" align="center">Data tidak ditemukan</td>
            </tr>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['kode'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($item['nama'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($item['kategori'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($item['jumlah'] ?? 0) ?></td>
                    <td><?= number_format($item['harga'] ?? 0) ?></td>
                    <td><?= htmlspecialchars($item['deskripsi'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- PAGINATION -->
    <br>
    <?php if ($page > 1): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">⬅ Prev</a>
    <?php endif; ?>

    <strong>Halaman <?= $page ?></strong>

    <?php if (!empty($data['next'])): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">Next ➡</a>
    <?php endif; ?>
</div>

</body>
</html>

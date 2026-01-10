<?php
session_start();

// ============================
// CEK LOGIN
// ============================
if (!isset($_SESSION['token'])) {
    header("Location: login.html");
    exit;
}

// ============================
// CEK PARAMETER ID
// ============================
if (!isset($_GET['id'])) {
    echo "ID pinjaman tidak ditemukan";
    exit;
}

$token = $_SESSION['token'];
$id    = (int) $_GET['id'];
$api_url = "https://ustiventory.dwirr.com/api/pinjaman/$id/";

// ============================
// AMBIL DETAIL PINJAMAN
// ============================
$ch = curl_init($api_url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code !== 200) {
    echo "Data pinjaman tidak ditemukan";
    exit;
}

$pinjaman = json_decode($response, true);

// ============================
// JOIN DETAIL BARANG
// ============================
$barang_detail = [];

foreach ($pinjaman['barang_diajukan'] as $item) {
    $kode = $item['barang'];

    $ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true
    ]);

    $res = curl_exec($ch);
    curl_close($ch);

    $barang = json_decode($res, true);

    $barang_detail[] = [
        'kode'   => $kode,
        'nama'   => $barang['nama']   ?? $item['nama_barang'],
        'gambar' => $barang['gambar'] ?? '',
        'jumlah' => $item['jumlah_pinjam']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pinjaman</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="container py-4">

    <div class="mb-3">
        <a href="daftar_pinjaman.php" class="btn btn-secondary">⬅ Kembali</a>
    </div>

    <!-- CARD UTAMA -->
    <div class="card shadow-lg rounded-4">
        <div class="card-body">

            <h3 class="mb-4 fw-bold text-primary">Detail Pinjaman</h3>

            <!-- DATA PEMINJAM -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="fw-semibold mb-2">Data Peminjam</h5>
                    <p><b>Nama:</b> <?= htmlspecialchars($pinjaman['nama_peminjam']) ?></p>
                    <p><b>Email:</b> <?= htmlspecialchars($pinjaman['email_peminjam']) ?></p>
                    <p><b>No HP:</b> <?= htmlspecialchars($pinjaman['no_hp_peminjam']) ?></p>
                    <p><b>Status:</b> <?= htmlspecialchars($pinjaman['status_peminjam']) ?></p>
                </div>

                <div class="col-md-6">
                    <h5 class="fw-semibold mb-2">Status Pinjaman</h5>

                    <?php
                    $badge = match($pinjaman['status_pinjaman']) {
                        'dipinjam' => 'bg-warning',
                        'selesai'  => 'bg-success',
                        default    => 'bg-secondary'
                    };
                    ?>

                    <span class="badge <?= $badge ?> px-3 py-2 text-white">
                        <?= htmlspecialchars($pinjaman['status_pinjaman']) ?>
                    </span>
                </div>
            </div>

            <hr>

            <!-- WAKTU -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <p><b>Mulai Rencana:</b><br><?= htmlspecialchars($pinjaman['waktu_mulai_rencana']) ?></p>
                    <p><b>Selesai Rencana:</b><br><?= htmlspecialchars($pinjaman['waktu_selesai_rencana']) ?></p>
                </div>

                <div class="col-md-6">
                    <?php if($pinjaman['waktu_mulai_aktual']): ?>
                        <p><b>Mulai Aktual:</b><br><?= htmlspecialchars($pinjaman['waktu_mulai_aktual']) ?></p>
                    <?php endif; ?>

                    <?php if($pinjaman['waktu_selesai_aktual']): ?>
                        <p><b>Selesai Aktual:</b><br><?= htmlspecialchars($pinjaman['waktu_selesai_aktual']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <p><b>Keperluan:</b><br><?= nl2br(htmlspecialchars($pinjaman['keperluan'])) ?></p>

            <?php if ($pinjaman['catatan']): ?>
                <p><b>Catatan:</b><br><?= nl2br(htmlspecialchars($pinjaman['catatan'])) ?></p>
            <?php endif; ?>

            <hr>

            <!-- BARANG -->
            <h5 class="fw-semibold mb-3">Barang Dipinjam</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($barang_detail as $b): ?>
                        <tr>
                            <td>
                                <?php if($b['gambar']): ?>
                                    <img src="<?= htmlspecialchars($b['gambar']) ?>"
                                         class="rounded shadow"
                                         style="max-width:120px">
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($b['kode']) ?></td>
                            <td><?= htmlspecialchars($b['nama']) ?></td>
                            <td><?= htmlspecialchars($b['jumlah']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>

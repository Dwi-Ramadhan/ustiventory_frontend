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
    die("Kode barang tidak ditemukan");
}

$token = $_SESSION['token'];
$kode_barang = $_GET['kode'];

/* =========================
   AMBIL PENGAJUAN DISETUJUI
========================= */
$ch = curl_init("https://ustiventory.dwirr.com/api/pengajuan/?status=disetujui");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Peminjam Barang <?= htmlspecialchars($kode_barang) ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container py-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-blue-700">
            📄 Detail Peminjam Barang
        </h2>
        <p class="text-gray-600">
            Kode Barang: <span class="font-semibold"><?= htmlspecialchars($kode_barang) ?></span>
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded shadow-sm p-4">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light text-center">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Status</th>
                    <th>Jumlah</th>
                    <th>Waktu</th>
                    <th>Keperluan</th>
                    <th>Detail</th>
                </tr>
                </thead>

                <tbody>
                <?php
                $ada = false;

                if (!empty($data['results'])):
                    foreach ($data['results'] as $p):
                        foreach ($p['barang_diajukan'] as $b):
                            if ($b['barang'] === $kode_barang):
                                $ada = true;
                ?>
                <tr>
                    <td><?= htmlspecialchars($p['nama_peminjam']) ?></td>
                    <td><?= htmlspecialchars($p['email_peminjam']) ?></td>
                    <td><?= htmlspecialchars($p['no_hp_peminjam']) ?></td>
                    <td class="text-center">
                        <span class="badge bg-success">
                            <?= htmlspecialchars($p['status_peminjam']) ?>
                        </span>
                    </td>
                    <td class="text-center fw-semibold">
                        <?= htmlspecialchars($b['jumlah_pinjam']) ?>
                    </td>
                    <td>
                        <?= date('d-m-Y', strtotime($p['waktu_mulai_rencana'])) ?>
                        <br>
                        <span class="text-muted">s/d</span>
                        <br>
                        <?= date('d-m-Y', strtotime($p['waktu_selesai_rencana'])) ?>
                    </td>
                    <td style="max-width:220px">
                        <?= nl2br(htmlspecialchars($p['keperluan'])) ?>
                    </td>
                    <td class="text-center">
                        <a href="pengajuan_detail.php?id=<?= $p['id'] ?>"
                           class="btn btn-sm btn-outline-primary">
                            🔍 Lihat
                        </a>
                    </td>
                </tr>
                <?php
                            endif;
                        endforeach;
                    endforeach;
                endif;

                if (!$ada):
                ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        Tidak ada data peminjaman untuk barang ini
                    </td>
                </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- AKSI -->
        <div class="mt-4">
            <a href="dashboard.php" class="btn btn-secondary">
                ⬅ Kembali ke Dashboard
            </a>
        </div>

    </div>

</div>

</body>
</html>


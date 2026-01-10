<?php


/* =========================
   CEK LOGIN
========================= */
if (!isset($_SESSION['token'])) {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID pengajuan tidak ditemukan";
    exit;
}

$token = $_SESSION['token'];
$id    = (int) $_GET['id'];
$api_url = "https://ustiventory.dwirr.com/api/pengajuan/$id/";

/* =========================
   SETUJUI + BUAT DATA PINJAMAN
========================= */
if (isset($_POST['setujui'])) {

    // 1. Setujui pengajuan dulu
    $payload = json_encode([
        "status_pengajuan" => "disetujui"
    ]);

    $ch = curl_init($api_url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => "PATCH",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            "Authorization: Token $token",
            "Content-Type: application/json"
        ]
    ]);

    $approveRes = curl_exec($ch);
    curl_close($ch);

    /* =========================
       2. BUAT PINJAMAN
    ========================= */
    $pinjamPayload = json_encode([
        "pengajuan" => $id   // <-- INI YANG WAJIB!
    ]);

    $ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $pinjamPayload,
        CURLOPT_HTTPHEADER => [
            "Authorization: Token $token",
            "Content-Type: application/json"
        ]
    ]);

    $pinjamRes = curl_exec($ch);
    $pinjamCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($pinjamCode != 201) {
        echo "<p style='color:red;'>⚠️ Pengajuan disetujui tapi gagal membuat data pinjaman!</p>";
        echo "<pre>$pinjamRes</pre>";
        exit;
    }

    header("Location: pengajuan_detail.php?id=$id&msg=disetujui");
    exit;
}


/* =========================
   TOLAK (DELETE)
========================= */
if (isset($_POST['tolak'])) {

    $ch = curl_init($api_url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => "DELETE",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Token $token"
        ]
    ]);

    curl_exec($ch);
    curl_close($ch);

    header("Location: daftar_pengajuan.php?msg=ditolak");
    exit;
}


/* =========================
   AMBIL DETAIL PENGAJUAN
========================= */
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
    echo "Pengajuan tidak ditemukan";
    exit;
}

$pengajuan = json_decode($response, true);


/* =========================
   JOIN DETAIL BARANG
========================= */
$barang_detail = [];

foreach ($pengajuan['barang_diajukan'] as $item) {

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
        'nama'   => $barang['nama']   ?? '-',
        'gambar' => $barang['gambar'] ?? '',
        'jumlah' => $item['jumlah_pinjam']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>Detail Pengajuan</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-100">

<div class="container py-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-blue-700">📄 Detail Pengajuan</h2>
        
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'disetujui'): ?>
        <div class="alert alert-success">
            ✅ Pengajuan berhasil disetujui dan otomatis masuk daftar pinjaman
        </div>
    <?php endif; ?>

    <!-- CARD -->
    <div class="bg-white rounded shadow-sm p-4">

        <!-- DATA PEMINJAM -->
        <h5 class="fw-bold text-primary mb-3"> Data Peminjam</h5>
        <div class="row mb-3">
            <div class="col-md-6">
                <p><b>Nama:</b> <?= htmlspecialchars($pengajuan['nama_peminjam']) ?></p>
                <p><b>Email:</b> <?= htmlspecialchars($pengajuan['email_peminjam']) ?></p>
                <p><b>No HP:</b> <?= htmlspecialchars($pengajuan['no_hp_peminjam']) ?></p>
            </div>
            <div class="col-md-6">
                <p>
                    <b>Status Peminjam:</b>
                    <span class="badge bg-info">
                        <?= htmlspecialchars($pengajuan['status_peminjam']) ?>
                    </span>
                </p>
                <p>
                    <b>Status Pengajuan:</b>
                    <?php if ($pengajuan['status_pengajuan'] === 'menunggu'): ?>
                        <span class="badge bg-warning text-dark">Menunggu</span>
                    <?php else: ?>
                        <span class="badge bg-success">Disetujui</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <hr>

        <!-- INFORMASI PINJAMAN -->
        <h5 class="fw-bold text-primary mb-3">⏱ Informasi Peminjaman</h5>
        <p><b>Waktu Mulai:</b>
            <?= date('d-m-Y H:i', strtotime($pengajuan['waktu_mulai_rencana'])) ?>
        </p>
        <p><b>Waktu Selesai:</b>
            <?= date('d-m-Y H:i', strtotime($pengajuan['waktu_selesai_rencana'])) ?>
        </p>
        <p><b>Keperluan:</b><br>
            <?= nl2br(htmlspecialchars($pengajuan['keperluan'])) ?>
        </p>

        <hr>

        <!-- BARANG DIAJUKAN -->
        <h5 class="fw-bold text-primary mb-3">📦 Barang Diajukan</h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                <tr>
                    <th>Gambar</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Jumlah</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($barang_detail as $b): ?>
                <tr>
                    <td class="text-center">
                        <?php if ($b['gambar']): ?>
                            <img src="<?= htmlspecialchars($b['gambar']) ?>"
                                 class="rounded shadow-sm"
                                 style="max-width:100px">
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($b['kode']) ?></td>
                    <td><?= htmlspecialchars($b['nama']) ?></td>
                    <td class="text-center fw-semibold">
                        <?= htmlspecialchars($b['jumlah']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- AKSI -->
        <?php if ($pengajuan['status_pengajuan'] === 'menunggu'): ?>
        <div class="mt-4">
            <form method="POST" class="d-inline"
                  onsubmit="return confirm('Setujui pengajuan ini?')">
                <button type="submit" name="setujui"
                        class="btn btn-success">
                    ✅ Setujui
                </button>
            </form>

            <form method="POST" class="d-inline"
                  onsubmit="return confirm('Tolak pengajuan ini?')">
                <button type="submit" name="tolak"
                        class="btn btn-danger">
                    ❌ Tolak
                </button>
            </form>
        </div>
        <?php endif; ?>

        <div class="mt-4">
            <a href="dashboard.php" class="btn btn-secondary">
                ⬅ Kembali ke Daftar Pengajuan
            </a>
        </div>

    </div>

</div>

</body>
</html>


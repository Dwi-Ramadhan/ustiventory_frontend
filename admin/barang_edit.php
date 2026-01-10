<?php
require_once __DIR__ . '/auth.php';

/* =========================
   CEK LOGIN
========================= */
if (!isset($_SESSION['token'])) {
    header("Location: ../login.html");
    exit;
}

if (empty($_GET['kode'])) {
    die("Kode barang tidak ditemukan");
}

$token = $_SESSION['token'];
$kode  = $_GET['kode'];
$pesan = "";

/* =========================
   PROSES UPDATE (PATCH)
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        "nama"      => $_POST['nama'],
        "kategori"  => $_POST['kategori'],
        "jumlah"    => (int) $_POST['jumlah'],
        "deskripsi" => $_POST['deskripsi']
    ];

    // Upload gambar (JIKA ADA)
    if (!empty($_FILES['gambar']['name'])) {
        $data['gambar'] = new CURLFile(
            $_FILES['gambar']['tmp_name'],
            $_FILES['gambar']['type'],
            $_FILES['gambar']['name']
        );
    }

    $ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => "PATCH",
        CURLOPT_HTTPHEADER     => [
            "Authorization: Token $token"
            // ⛔ JANGAN set Content-Type
        ],
        CURLOPT_POSTFIELDS     => $data
    ]);

    $response = curl_exec($ch);
    $http     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http === 200) {
        $pesan = "✅ Barang berhasil diupdate";
    } else {
        $pesan = "❌ Gagal update<pre>$response</pre>";
    }
}

/* =========================
   AMBIL DATA BARANG
========================= */
$ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

$data = json_decode(curl_exec($ch), true);
curl_close($ch);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Barang</title>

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
            ✏️ Edit Barang <span class="text-gray-600">(<?= htmlspecialchars($kode) ?>)</span>
        </h2>
        <p class="text-gray-600">Perbarui data barang inventaris</p>
    </div>

    <!-- PESAN -->
    <?php if ($pesan): ?>
        <div class="alert <?= str_contains($pesan,'berhasil')?'alert-success':'alert-danger' ?>">
            <?= $pesan ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="bg-white p-4 rounded shadow-sm">
        <form method="POST" enctype="multipart/form-data" class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= htmlspecialchars($data['nama']) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control"
                       value="<?= htmlspecialchars($data['kategori']) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control"
                       value="<?= htmlspecialchars($data['jumlah']) ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Gambar Barang</label>
                <?php if (!empty($data['gambar'])): ?>
                    <div class="mb-2">
                        <img src="<?= htmlspecialchars($data['gambar']) ?>"
                             class="rounded shadow w-24">
                    </div>
                <?php endif; ?>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            <div class="col-md-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="form-control"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
            </div>

            <div class="col-md-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    💾 Simpan Perubahan
                </button>

                <a href="barang.php" class="btn btn-secondary">
                    ⬅ Kembali
                </a>
            </div>

        </form>
    </div>

</div>

</body>
</html>


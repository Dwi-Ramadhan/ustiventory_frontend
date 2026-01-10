<?php


$token = $_SESSION['token'];
$pesan = "";

/* =========================
   PROSES SIMPAN BARANG
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        "kode" => $_POST['kode'],
        "nama" => $_POST['nama'],
        "kategori" => $_POST['kategori'],
        "jumlah" => $_POST['jumlah'],
        "deskripsi" => $_POST['deskripsi']
    ];

    if (!empty($_FILES['gambar']['name'])) {
        $data['gambar'] = new CURLFile(
            $_FILES['gambar']['tmp_name'],
            $_FILES['gambar']['type'],
            $_FILES['gambar']['name']
        );
    }

    $ch = curl_init("https://ustiventory.dwirr.com/api/barang/");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Token $token"
        ],
        CURLOPT_POSTFIELDS => $data
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 201) {
        $pesan = "Barang berhasil ditambahkan";
    } else {
        $pesan = "Gagal: " . htmlspecialchars($response);
    }
}
?>




<div class="container py-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-blue-700">➕ Tambah Barang Baru</h2>
        <p class="text-gray-600">Form input data barang inventaris</p>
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
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>

            <div class="col-md-12">
                <label class="form-label">Gambar Barang</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            <div class="col-md-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control"></textarea>
            </div>

            <div class="col-md-12 d-flex gap-2">
                <button type="submit" class="btn btn-success px-4">
                    💾 Simpan
                </button>

                <a href="dashboard.php" class="btn btn-secondary">
                    ⬅ Kembali
                </a>
            </div>

        </form>
    </div>

</div>




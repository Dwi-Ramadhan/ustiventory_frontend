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
    echo "Kode barang tidak ditemukan";
    exit;
}

$token = $_SESSION['token'];
$kode  = $_GET['kode'];
$pesan = "";

/* =========================
   PROSES PATCH
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [];

    /* ⬇️ HANYA FIELD YANG DIISI */
    if ($_POST['nama'] !== '')      $data['nama'] = $_POST['nama'];
    if ($_POST['kategori'] !== '')  $data['kategori'] = $_POST['kategori'];
    if ($_POST['jumlah'] !== '')    $data['jumlah'] = $_POST['jumlah'];
    if ($_POST['deskripsi'] !== '') $data['deskripsi'] = $_POST['deskripsi'];

    if (!empty($_FILES['gambar']['name'])) {
        $data['gambar'] = new CURLFile(
            $_FILES['gambar']['tmp_name'],
            $_FILES['gambar']['type'],
            $_FILES['gambar']['name']
        );
    }

    if (empty($data)) {
        $pesan = "❌ Tidak ada data yang diubah";
    } else {

        $url = "https://ustiventory.dwirr.com/api/barang/" . urlencode($kode) . "/";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "PATCH",
            CURLOPT_HTTPHEADER => [
                "Authorization: Token $token"
            ],
            CURLOPT_POSTFIELDS => $data
        ]);

        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            $pesan = "✅ Barang berhasil diupdate sebagian";
        } else {
            $pesan = "❌ Gagal PATCH <pre>" . htmlspecialchars($result) . "</pre>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Partial Update Barang</title>
</head>
<body>

<h2>Update Sebagian Barang</h2>

<?php if ($pesan): ?>
    <p><?= $pesan ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Nama (opsional)</label><br>
    <input type="text" name="nama"><br><br>

    <label>Kategori (opsional)</label><br>
    <input type="text" name="kategori"><br><br>

    <label>Jumlah (opsional)</label><br>
    <input type="number" name="jumlah"><br><br>

    <label>Gambar (opsional)</label><br>
    <input type="file" name="gambar" accept="image/*"><br><br>

    <label>Deskripsi (opsional)</label><br>
    <textarea name="deskripsi"></textarea><br><br>

    <button type="submit">Update Sebagian</button>
</form>

<br>
<a href="barang.php">⬅ Kembali</a>

</body>
</html>

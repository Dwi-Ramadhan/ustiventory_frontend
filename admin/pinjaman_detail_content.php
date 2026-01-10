<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['token'])) {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID pinjaman tidak ditemukan";
    exit;
}

$token = $_SESSION['token'];
$id = (int)$_GET['id'];

/* ===========================
   AMBIL DETAIL PINJAMAN
=========================== */
$ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/$id/");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
]);
$res = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http !== 200) {
    echo "<div class='alert alert-danger'>Data pinjaman tidak ditemukan</div>";
    exit;
}

$pinjaman = json_decode($res, true);

/* ===========================
   JOIN DATA BARANG
=========================== */
$barang_detail = [];

foreach ($pinjaman['barang_diajukan'] as $item) {
    $kode = $item['barang'];

    $ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $r = curl_exec($ch);
    curl_close($ch);

    $barang = json_decode($r, true);

    $barang_detail[] = [
        "kode"   => $kode,
        "nama"   => $barang['nama'] ?? $item['nama_barang'],
        "gambar" => $barang['gambar'] ?? "",
        "jumlah" => $item['jumlah_pinjam']
    ];
}
?>
<div class="container py-4">

<a href="dashboard.php?load=daftar_pinjaman_content.php" class="btn btn-secondary mb-3">
⬅ Kembali
</a>

<div class="card shadow">
<div class="card-body">

<h3 class="text-primary mb-4">Detail Pinjaman</h3>

<div class="row">
<div class="col-md-6">
<p><b>Nama:</b> <?= htmlspecialchars($pinjaman['nama_peminjam']) ?></p>
<p><b>Email:</b> <?= htmlspecialchars($pinjaman['email_peminjam']) ?></p>
<p><b>No HP:</b> <?= htmlspecialchars($pinjaman['no_hp_peminjam']) ?></p>
<p><b>Status:</b> <?= htmlspecialchars($pinjaman['status_peminjam']) ?></p>
</div>

<div class="col-md-6">
<?php
$warna = $pinjaman['status_pinjaman']=='selesai'?'bg-success':'bg-warning';
?>
<p><b>Status Pinjaman:</b><br>
<span class="badge <?= $warna ?>"><?= $pinjaman['status_pinjaman'] ?></span>
</p>
</div>
</div>

<hr>

<p><b>Mulai:</b> <?= $pinjaman['waktu_mulai_rencana'] ?></p>
<p><b>Selesai:</b> <?= $pinjaman['waktu_selesai_rencana'] ?></p>

<?php if($pinjaman['waktu_mulai_aktual']): ?>
<p><b>Mulai Aktual:</b> <?= $pinjaman['waktu_mulai_aktual'] ?></p>
<?php endif; ?>

<?php if($pinjaman['waktu_selesai_aktual']): ?>
<p><b>Selesai Aktual:</b> <?= $pinjaman['waktu_selesai_aktual'] ?></p>
<?php endif; ?>

<p><b>Keperluan:</b><br><?= nl2br(htmlspecialchars($pinjaman['keperluan'])) ?></p>

<?php if($pinjaman['catatan']): ?>
<p><b>Catatan:</b><br><?= nl2br(htmlspecialchars($pinjaman['catatan'])) ?></p>
<?php endif; ?>

<hr>

<h5>Barang Dipinjam</h5>

<table class="table table-bordered text-center">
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
<img src="<?= $b['gambar'] ?>" style="max-width:80px">
<?php else: ?>-<?php endif; ?>
</td>
<td><?= $b['kode'] ?></td>
<td><?= $b['nama'] ?></td>
<td><?= $b['jumlah'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>
</div>
</div>

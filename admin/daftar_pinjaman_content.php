<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['token'])) exit;

$token = $_SESSION['token'];
$search = $_GET['search'] ?? "";

/* =========================
   HANDLE SELESAIKAN PINJAMAN
========================= */
if (isset($_POST['selesaikan'])) {
    $pinjam_id = (int)$_POST['pinjam_id'];
    $barang_list = json_decode($_POST['barang'], true);
    $tanggal = date('d-m-Y H:i');

    foreach ($barang_list as $b) {
        $kode = $b['barang'];
        $jumlah = (int)$b['jumlah_pinjam'];

        $ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $res = curl_exec($ch);
        curl_close($ch);

        $barang = json_decode($res, true);
        $stok = (int)($barang['stok_tersedia'] ?? 0);
        $stok_baru = $stok + $jumlah;

        $payload = json_encode(["stok_tersedia" => $stok_baru]);

        $ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => "PATCH",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                "Authorization: Token $token",
                "Content-Type: application/json"
            ]
        ]);
        curl_exec($ch);
        curl_close($ch);
    }

    $payload_pinjaman = json_encode([
        "status_pinjaman" => "selesai",
        "catatan" => "Pinjaman telah diselesaikan pada $tanggal",
        "waktu_selesai_aktual" => date('c')
    ]);

    $ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/$pinjam_id/");
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => "PATCH",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $payload_pinjaman,
        CURLOPT_HTTPHEADER => [
            "Authorization: Token $token",
            "Content-Type: application/json"
        ]
    ]);
    curl_exec($ch);
    curl_close($ch);

    echo "<script>
window.location = 'dashboard.php?load=daftar_pinjaman_content.php&msg=selesai';
</script>";
exit;

}

/* =========================
   HANDLE HAPUS PINJAMAN
========================= */
if (isset($_POST['hapus'])) {
    $pinjam_id = (int)$_POST['pinjam_id'];
    $barang_list = json_decode($_POST['barang'], true);

    foreach ($barang_list as $b) {
        $kode = $b['barang'];
        $jumlah = (int)$b['jumlah_pinjam'];

        $ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $res = curl_exec($ch);
        curl_close($ch);

        $barang = json_decode($res, true);
        $stok = (int)($barang['stok_tersedia'] ?? 0);
        $stok_baru = $stok + $jumlah;

        $payload = json_encode(["stok_tersedia" => $stok_baru]);

        $ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => "PATCH",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                "Authorization: Token $token",
                "Content-Type: application/json"
            ]
        ]);
        curl_exec($ch);
        curl_close($ch);
    }

    $ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/$pinjam_id/");
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => "DELETE",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
    ]);
    curl_exec($ch);
    curl_close($ch);

    echo "<script>
window.location = 'dashboard.php?load=daftar_pinjaman_content.php&msg=hapus';
</script>";
exit;

}

/* =========================
   AMBIL DATA PINJAMAN
========================= */
$results = [];

$ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/?status=dipinjam" . ($search ? "&search=" . urlencode($search) : ""));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
]);
$res = curl_exec($ch);
curl_close($ch);
$data = json_decode($res, true);
$results = $data['results'] ?? [];

$ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/?status=selesai" . ($search ? "&search=" . urlencode($search) : ""));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
]);
$res = curl_exec($ch);
curl_close($ch);
$data = json_decode($res, true);
$results = array_merge($results, $data['results'] ?? []);
?>

<h4 class="mb-3">📄 Daftar Pinjaman (Dipinjam & Selesai)</h4>

<?php if(isset($_GET['msg']) && $_GET['msg']=="selesai"): ?>
<div class="alert alert-success">✔️ Pinjaman berhasil diselesaikan</div>
<?php endif; ?>

<?php if(isset($_GET['msg']) && $_GET['msg']=="hapus"): ?>
<div class="alert alert-danger">🗑️ Pinjaman berhasil dihapus</div>
<?php endif; ?>

<form method="GET" class="mb-3 d-flex">
    <input type="hidden" name="load" value="daftar_pinjaman_content.php">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control me-2" placeholder="Cari nama / email...">
    <button class="btn btn-primary">Cari</button>
</form>

<table class="table table-bordered table-hover">
<thead class="table-dark text-center">
<tr>
<th>ID</th>
<th>Peminjam</th>
<th>Kontak</th>
<th>Status</th>
<th>Waktu</th>
<th>Barang</th>
<th>Keperluan</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if(empty($results)): ?>
<tr><td colspan="8" class="text-center text-muted">Tidak ada data pinjaman</td></tr>
<?php endif; ?>

<?php foreach($results as $pinjam): ?>
<tr>
<td><?= $pinjam['id'] ?></td>
<td><b><?= htmlspecialchars($pinjam['nama_peminjam']) ?></b><br><small><?= htmlspecialchars($pinjam['email_peminjam']) ?></small></td>
<td><?= htmlspecialchars($pinjam['no_hp_peminjam']) ?></td>
<td class="text-center"><span class="badge <?= $pinjam['status_pinjaman']=='selesai'?'bg-success':'bg-warning' ?>"><?= $pinjam['status_pinjaman'] ?></span></td>
<td><?= $pinjam['waktu_mulai_rencana'] ?><br>s/d<br><?= $pinjam['waktu_selesai_rencana'] ?></td>
<td>
<?php foreach($pinjam['barang_diajukan'] as $item): ?>
<b><?= $item['nama_barang'] ?></b><br>Kode: <?= $item['barang'] ?> × <?= $item['jumlah_pinjam'] ?><br>
<?php endforeach; ?>
</td>
<td><?= nl2br(htmlspecialchars($pinjam['keperluan'])) ?><br><small><?= htmlspecialchars($pinjam['catatan'] ?? '') ?></small></td>
<td class="text-center">
<?php if($pinjam['status_pinjaman']!='selesai'): ?>
<form method="POST">
<input type="hidden" name="pinjam_id" value="<?= $pinjam['id'] ?>">
<input type="hidden" name="barang" value='<?= json_encode($pinjam["barang_diajukan"]) ?>'>
<button class="btn btn-success btn-sm" name="selesaikan">✔ Selesai</button>
</form>
<?php endif; ?>
<form method="POST" class="mt-1">
<input type="hidden" name="pinjam_id" value="<?= $pinjam['id'] ?>">
<input type="hidden" name="barang" value='<?= json_encode($pinjam["barang_diajukan"]) ?>'>
<button class="btn btn-danger btn-sm" name="hapus">🗑 Hapus</button>
 <a href="dashboard.php?load=pinjaman_detail_content.php&id=<?= $pinjam['id'] ?>"
   class="btn btn-primary btn-sm">
   🔍 Detail
</a>


</form>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

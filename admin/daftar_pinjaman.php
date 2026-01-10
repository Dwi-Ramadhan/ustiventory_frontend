<?php
session_start();
if (!isset($_SESSION['token'])) {
    header("Location: login.html");
    exit;
}

$token = $_SESSION['token'];
$search = $_GET['search'] ?? "";

/* =========================
   HANDLE SELESAIKAN PINJAMAN
========================= */
if (isset($_POST['selesaikan'])) {
    $pinjam_id = (int)$_POST['pinjam_id'];
    $barang_list = json_decode($_POST['barang'], true);
    $tanggal = date('d-m-Y H:i');

    /* Kembalikan stok barang */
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

    /* Ubah status pinjaman menjadi selesai */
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

    header("Location: dashboard.php?load=daftar_pinjaman_content.php&msg=selesai");
    exit;
}

/* =========================
   HANDLE HAPUS PINJAMAN
========================= */
if (isset($_POST['hapus'])) {
    $pinjam_id = (int)$_POST['pinjam_id'];
    $barang_list = json_decode($_POST['barang'], true);

    /* Kembalikan stok barang */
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

    /* Hapus pinjaman */
    $ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/$pinjam_id/");
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => "DELETE",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
    ]);
    curl_exec($ch);
    curl_close($ch);

    header("Location: daftar_pinjaman.php?msg=hapus");
    exit;
}

/* =========================
   AMBIL DATA PINJAMAN (gabungkan dipinjam + selesai)
========================= */
$results = [];

// Ambil status dipinjam
$ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/?status=dipinjam" . ($search ? "&search=" . urlencode($search) : ""));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
]);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
$results = $data['results'] ?? [];

// Ambil status selesai
$ch = curl_init("https://ustiventory.dwirr.com/api/pinjaman/?status=selesai" . ($search ? "&search=" . urlencode($search) : ""));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["Authorization: Token $token"]
]);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
$results = array_merge($results, $data['results'] ?? []);

?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>Daftar Pinjaman</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
<style>
table{border-collapse:collapse;width:100%}
th,td{border:1px solid #ccc;padding:8px;vertical-align:top}
img{max-width:80px;border-radius:6px}
textarea{width:100%;resize:none}
button{margin-top:4px;margin-right:4px}
</style>
</head>
<body class="bg-gray-100">

<!-- NAVBAR -->
<nav class="bg-[#0B5ED7] text-white px-6 py-3 flex justify-between items-center">
  <div>
    <h1 class="text-lg font-semibold">USTiventory – Admin</h1>
    <p class="text-sm">Manajemen Pinjaman Barang</p>
  </div>
  <div class="flex gap-2">
    <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
    <a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
  </div>
</nav>

<!-- CONTENT -->
<div class="px-6 py-6">

<div class="bg-white rounded-xl shadow-md p-5">

  <h2 class="text-xl font-bold text-blue-700 mb-4">
    📄 Daftar Pinjaman (Dipinjam & Selesai)
  </h2>

  <!-- MESSAGE -->
  <?php if(isset($_GET['msg']) && $_GET['msg']=="selesai"): ?>
    <div class="alert alert-success">
      ✔️ Pinjaman berhasil diselesaikan & stok dikembalikan
    </div>
  <?php elseif(isset($_GET['msg']) && $_GET['msg']=="hapus"): ?>
    <div class="alert alert-danger">
      🗑️ Pinjaman berhasil dihapus & stok dikembalikan
    </div>
  <?php endif; ?>

  <!-- SEARCH -->
  <form method="GET" class="mb-4 max-w-md flex gap-2">
    <input type="text"
           name="search"
           value="<?= htmlspecialchars($search) ?>"
           placeholder="Cari nama / email..."
           class="form-control">
    <button class="btn btn-primary">Cari</button>
  </form>

  <!-- TABLE -->
  <div class="overflow-x-auto">
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-primary text-center">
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

<?php if (empty($results)): ?>
<tr>
  <td colspan="8" class="text-center text-muted">
    Tidak ada data pinjaman
  </td>
</tr>
<?php endif; ?>

<?php foreach ($results as $pinjam): ?>
<tr>
<td><?= $pinjam['id'] ?></td>

<td>
  <b><?= htmlspecialchars($pinjam['nama_peminjam']) ?></b><br>
  <small><?= htmlspecialchars($pinjam['email_peminjam']) ?></small>
</td>

<td>
  <?= htmlspecialchars($pinjam['no_hp_peminjam']) ?>
</td>

<td class="text-center">
  <span class="badge <?= $pinjam['status_pinjaman']=='selesai'?'bg-success':'bg-warning' ?>">
    <?= htmlspecialchars($pinjam['status_pinjaman']) ?>
  </span>
</td>

<td class="text-sm">
  <?= $pinjam['waktu_mulai_rencana'] ?><br>
  <span class="text-muted">s/d</span><br>
  <?= $pinjam['waktu_selesai_rencana'] ?>
</td>

<td class="text-sm">
<?php foreach ($pinjam['barang_diajukan'] as $item): ?>
<?php
$kode = $item['barang'];
$ch = curl_init("https://ustiventory.dwirr.com/api/barang/$kode/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$res = curl_exec($ch);
curl_close($ch);
$barang = json_decode($res, true);
?>
<div class="mb-2">
  <?php if(!empty($barang['gambar'])): ?>
    <img src="<?= $barang['gambar'] ?>" class="h-14 rounded mb-1">
  <?php endif; ?>
  <b><?= htmlspecialchars($barang['nama'] ?? $item['nama_barang']) ?></b><br>
  <small>Kode: <?= $kode ?> × <?= $item['jumlah_pinjam'] ?></small>
</div>
<?php endforeach; ?>
</td>

<td class="text-sm">
  <?= nl2br(htmlspecialchars($pinjam['keperluan'])) ?>
  <?php if(!empty($pinjam['catatan'])): ?>
    <br><b>Catatan:</b> <?= htmlspecialchars($pinjam['catatan']) ?>
  <?php endif; ?>
</td>

<td class="text-center">
<?php if($pinjam['status_pinjaman'] !== 'selesai'): ?>
<form method="POST" class="mb-1"
      onsubmit="return confirm('Selesaikan pinjaman dan kembalikan stok?')">
  <input type="hidden" name="pinjam_id" value="<?= $pinjam['id'] ?>">
  <input type="hidden" name="barang" value='<?= json_encode($pinjam["barang_diajukan"]) ?>'>
  <button class="btn btn-success btn-sm" name="selesaikan">
    ✔️ Selesaikan
  </button>
</form>
<?php endif; ?>

<form method="POST"
      onsubmit="return confirm('Hapus pinjaman ini dan kembalikan stok?')">
  <input type="hidden" name="pinjam_id" value="<?= $pinjam['id'] ?>">
  <input type="hidden" name="barang" value='<?= json_encode($pinjam["barang_diajukan"]) ?>'>
  <button class="btn btn-danger btn-sm" name="hapus">
    🗑️ Hapus
  </button>
</form>

<a href="pinjaman_detail.php?id=<?= $pinjam['id'] ?>"
   class="btn btn-outline-primary btn-sm mt-1">
   Detail
</a>
</td>

</tr>
<?php endforeach; ?>

    </tbody>
  </table>
  </div>

</div>

</div>

</body>

</html>

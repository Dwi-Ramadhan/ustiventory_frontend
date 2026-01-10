<?php

/* =========================
   CEK LOGIN
========================= */
if (!isset($_SESSION['token'])) {
    header("Location: login.html");
    exit;
}

$token = $_SESSION['token'];

/* =========================
   AMBIL PARAMETER QUERY
========================= */
$page      = $_GET['page'] ?? 1;
$page_size = $_GET['page_size'] ?? 10;
$search    = $_GET['search'] ?? '';
$status    = $_GET['status'] ?? '';

/* =========================
   BUILD URL API
========================= */
$query = http_build_query([
    'page'      => $page,
    'page_size' => $page_size,
    'search'    => $search,
    'status'    => $status
]);

$url = "https://ustiventory.dwirr.com/api/pengajuan/?" . $query;

/* =========================
   REQUEST KE API
========================= */
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Token $token"
    ]
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code != 200) {
    echo "Gagal mengambil data pengajuan";
    exit;
}

$data = json_decode($response, true);

$pengajuan = $data['results'];
$count     = $data['count'];
$totalPage = ceil($count / $page_size);
?>
<div class="container py-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-blue-700">📄 Daftar Pengajuan</h2>
        <p class="text-gray-600">Kelola pengajuan peminjaman barang</p>
    </div>

    <!-- FILTER -->
    <form method="GET" class="row g-2 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari nama / email"
                   value="<?= htmlspecialchars($search) ?>">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">-- Semua Status --</option>
                <option value="menunggu" <?= $status=='menunggu'?'selected':'' ?>>Menunggu</option>
                <option value="disetujui" <?= $status=='disetujui'?'selected':'' ?>>Disetujui</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="page_size" class="form-select">
                <option value="5"  <?= $page_size==5?'selected':'' ?>>5</option>
                <option value="10" <?= $page_size==10?'selected':'' ?>>10</option>
                <option value="20" <?= $page_size==20?'selected':'' ?>>20</option>
            </select>
        </div>

        <div class="col-md-3 d-grid">
            <button class="btn btn-primary">🔍 Filter</button>
        </div>
    </form>

    <!-- TABEL -->
    <div class="bg-white rounded shadow-sm overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Status</th>
                <th>Keperluan</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            </thead>

            <tbody>
            <?php if (empty($pengajuan)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Tidak ada data
                    </td>
                </tr>
            <?php endif; ?>

            <?php foreach ($pengajuan as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($p['nama_peminjam']) ?></td>
                    <td><?= htmlspecialchars($p['email_peminjam']) ?></td>
                    <td>
                        <span class="badge 
                            <?= $p['status_pengajuan']=='disetujui'?'bg-success':'bg-warning text-dark' ?>">
                            <?= htmlspecialchars($p['status_pengajuan']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($p['keperluan']) ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($p['waktu_pengajuan_dibuat'])) ?></td>
                    <td>
                        <a href="dashboard.php?load=detail_pengajuan_content.php&id=<?= $p['id'] ?>"
   class="btn btn-primary btn-sm">
   🔍 Detail
</a>



                        
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4 flex gap-2 flex-wrap">
        <?php for ($i = 1; $i <= $totalPage; $i++): ?>
            <a href="?page=<?= $i ?>&page_size=<?= $page_size ?>&search=<?= urlencode($search) ?>&status=<?= $status ?>"
               class="px-3 py-1 rounded border 
               <?= $i == $page ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.btn-tolak');

    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Yakin menolak pengajuan ini?')) return;

            const id = this.dataset.id;

            fetch('pengajuan_hapus.php?id=' + id, {
                method: 'DELETE',
                headers: {
                    'Authorization': 'Token <?= $_SESSION['token'] ?>'
                }
            })
            .then(res => {
                if (res.status === 204) return 'success';
                return res.text();
            })
            .then(result => {
                if (result === 'success') {
                    alert('Pengajuan berhasil ditolak!');
                    // Hapus baris dari tabel
                    this.closest('tr').remove();
                } else {
                    alert('Gagal menolak pengajuan:\n' + result);
                }
            })
            .catch(err => alert('Error: ' + err));
        });
    });
});
</script>

